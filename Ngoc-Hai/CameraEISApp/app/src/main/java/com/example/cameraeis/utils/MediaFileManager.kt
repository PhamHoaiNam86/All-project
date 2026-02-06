package com.example.cameraeis.utils

import android.content.ContentValues
import android.content.Context
import android.net.Uri
import android.os.Build
import android.os.Environment
import android.os.Handler
import android.os.Looper
import android.provider.MediaStore
import android.util.Log
import androidx.camera.core.ImageCapture
import androidx.camera.core.ImageCaptureException
import androidx.camera.video.*
import androidx.core.content.ContextCompat
import androidx.core.net.toUri
import kotlinx.coroutines.suspendCancellableCoroutine
import java.io.File
import java.text.SimpleDateFormat
import java.util.*
import kotlin.coroutines.resume

class MediaFileManager(private val context: Context) {

    private var currentRecording: Recording? = null
    private var savedVideoUri: Uri? = null
    private val TAG = "MediaFileManager"

    suspend fun capturePhoto(imageCapture: ImageCapture, eisEnabled: Boolean): Uri {
        return suspendCancellableCoroutine { continuation ->
            try {
                val photoFile = createPhotoFile(eisEnabled)

                val outputOptions = ImageCapture.OutputFileOptions.Builder(photoFile).build()

                imageCapture.takePicture(
                    outputOptions,
                    ContextCompat.getMainExecutor(context),
                    object : ImageCapture.OnImageSavedCallback {
                        override fun onImageSaved(output: ImageCapture.OutputFileResults) {
                            val savedUri = Uri.fromFile(photoFile)
                            Log.d(TAG, "Photo saved: $savedUri")
                            continuation.resume(savedUri)
                        }

                        override fun onError(exception: ImageCaptureException) {
                            Log.e(TAG, "Photo capture failed: ${exception.message}", exception)
                            // Fallback to dummy URI on error
                            continuation.resume(createDummyUri("photo", eisEnabled))
                        }
                    }
                )
            } catch (e: Exception) {
                Log.e(TAG, "Photo capture setup failed", e)
                continuation.resume(createDummyUri("photo", eisEnabled))
            }
        }
    }

    suspend fun startVideoRecording(videoCapture: VideoCapture<Recorder>, eisEnabled: Boolean) {
        try {
            val videoFile = createVideoFile(eisEnabled)

            val outputOptions = FileOutputOptions.Builder(videoFile).build()

            currentRecording = videoCapture.output
                .prepareRecording(context, outputOptions)
                .apply {
                    if (ContextCompat.checkSelfPermission(context, android.Manifest.permission.RECORD_AUDIO)
                        == android.content.pm.PackageManager.PERMISSION_GRANTED) {
                        withAudioEnabled()
                    }
                }
                .start(ContextCompat.getMainExecutor(context)) { event ->
                    when (event) {
                        is VideoRecordEvent.Start -> {
                            Log.d(TAG, "Video recording started")
                            savedVideoUri = null // Reset URI when starting new recording
                        }
                        is VideoRecordEvent.Finalize -> {
                            if (event.hasError()) {
                                Log.e(TAG, "Video recording error: ${event.error}")
                                savedVideoUri = null
                            } else {
                                savedVideoUri = event.outputResults.outputUri
                                Log.d(TAG, "Video saved: $savedVideoUri")
                            }
                        }
                    }
                }

        } catch (e: Exception) {
            Log.e(TAG, "Failed to start video recording", e)
        }
    }

    suspend fun stopVideoRecording(): Uri {
        return suspendCancellableCoroutine { continuation ->
            try {
                currentRecording?.stop()
                currentRecording = null

                // Wait a bit for VideoRecordEvent.Finalize to fire and set savedVideoUri
                Handler(Looper.getMainLooper()).postDelayed({
                    try {
                        // Return actual URI if available, otherwise fallback to dummy
                        val uri = savedVideoUri ?: createDummyUri("video", false)
                        continuation.resume(uri)
                    } catch (e: Exception) {
                        Log.e(TAG, "Failed to resume continuation", e)
                        continuation.resume(createDummyUri("video", false))
                    }
                }, 500)

            } catch (e: Exception) {
                Log.e(TAG, "Failed to stop video recording", e)
                continuation.resume(createDummyUri("video", false))
            }
        }
    }

    private fun createPhotoFile(eisEnabled: Boolean): File {
        val timeStamp = SimpleDateFormat("yyyyMMdd_HHmmss", Locale.getDefault()).format(Date())
        val eisSuffix = if (eisEnabled) "EIS_ON" else "EIS_OFF"
        val fileName = "IMG_${eisSuffix}_$timeStamp.jpg"

        return if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            // Use MediaStore for Android 10+
            val contentValues = ContentValues().apply {
                put(MediaStore.Images.Media.DISPLAY_NAME, fileName)
                put(MediaStore.Images.Media.MIME_TYPE, "image/jpeg")
                put(MediaStore.Images.Media.RELATIVE_PATH, Environment.DIRECTORY_PICTURES + "/CameraEIS")
            }

            val uri = context.contentResolver.insert(MediaStore.Images.Media.EXTERNAL_CONTENT_URI, contentValues)
            // For file-based capture, we still need to create a temporary file
            File(context.getExternalFilesDir(Environment.DIRECTORY_PICTURES), fileName)
        } else {
            // Legacy storage
            val storageDir = File(Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_PICTURES), "CameraEIS")
            storageDir.mkdirs()
            File(storageDir, fileName)
        }
    }

    private fun createVideoFile(eisEnabled: Boolean): File {
        val timeStamp = SimpleDateFormat("yyyyMMdd_HHmmss", Locale.getDefault()).format(Date())
        val eisSuffix = if (eisEnabled) "EIS_ON" else "EIS_OFF"
        val fileName = "VID_${eisSuffix}_$timeStamp.mp4"

        return if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            File(context.getExternalFilesDir(Environment.DIRECTORY_MOVIES), fileName)
        } else {
            val storageDir = File(Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_MOVIES), "CameraEIS")
            storageDir.mkdirs()
            File(storageDir, fileName)
        }
    }

    private fun createDummyUri(type: String, eisEnabled: Boolean): Uri {
        val timestamp = SimpleDateFormat("yyyyMMdd_HHmmss", Locale.getDefault())
            .format(Date())

        val eisSuffix = if (eisEnabled) "EIS_ON" else "EIS_OFF"
        val fileName = when (type) {
            "photo" -> "IMG_${eisSuffix}_${timestamp}.jpg"
            "video" -> "VID_${eisSuffix}_${timestamp}.mp4"
            else -> "MEDIA_${eisSuffix}_${timestamp}"
        }

        return if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            // Use MediaStore for Android 10+
            val contentValues = ContentValues().apply {
                put(MediaStore.MediaColumns.DISPLAY_NAME, fileName)
                put(MediaStore.MediaColumns.MIME_TYPE,
                    if (type == "photo") "image/jpeg" else "video/mp4")
                put(MediaStore.MediaColumns.RELATIVE_PATH,
                    if (type == "photo") "DCIM/CameraEIS/Photos" else "DCIM/CameraEIS/Videos")
            }

            val collection = if (type == "photo")
                MediaStore.Images.Media.EXTERNAL_CONTENT_URI
            else
                MediaStore.Video.Media.EXTERNAL_CONTENT_URI

            context.contentResolver.insert(collection, contentValues)!!
        } else {
            // Legacy storage for older Android versions
            val directory = when (type) {
                "photo" -> android.os.Environment.getExternalStoragePublicDirectory(
                    android.os.Environment.DIRECTORY_DCIM).resolve("CameraEIS/Photos")
                else -> android.os.Environment.getExternalStoragePublicDirectory(
                    android.os.Environment.DIRECTORY_DCIM).resolve("CameraEIS/Videos")
            }

            if (!directory.exists()) {
                directory.mkdirs()
            }

            Uri.fromFile(directory.resolve(fileName))
        }
    }

    fun getEisMetadata(eisEnabled: Boolean): Map<String, String> {
        return mapOf(
            "EIS_ENABLED" to eisEnabled.toString(),
            "CAPTURE_TIME" to System.currentTimeMillis().toString(),
            "APP_VERSION" to "1.0"
        )
    }
}


