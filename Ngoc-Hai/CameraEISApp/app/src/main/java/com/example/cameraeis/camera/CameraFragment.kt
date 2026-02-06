package com.example.cameraeis.camera

import android.Manifest
import android.content.pm.PackageManager
import android.hardware.camera2.CameraMetadata
import android.hardware.camera2.CaptureRequest
import android.os.Bundle
import android.util.Log
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import androidx.camera.camera2.interop.Camera2Interop
import androidx.camera.core.Camera
import androidx.camera.core.CameraSelector
import androidx.camera.core.ImageCapture
import androidx.camera.core.Preview
import androidx.camera.lifecycle.ProcessCameraProvider
import androidx.camera.video.Quality
import androidx.camera.video.QualitySelector
import androidx.camera.video.Recorder
import androidx.camera.video.VideoCapture
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import androidx.fragment.app.Fragment
import androidx.fragment.app.viewModels
import androidx.lifecycle.lifecycleScope
import com.example.cameraeis.R
import com.example.cameraeis.databinding.FragmentCameraBinding
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch
import java.util.concurrent.ExecutorService
import java.util.concurrent.Executors

class CameraFragment : Fragment() {

    private var _binding: FragmentCameraBinding? = null
    private val binding get() = _binding!!

    private val viewModel: CameraViewModel by viewModels()

    private var imageCapture: ImageCapture? = null
    private var videoCapture: VideoCapture<Recorder>? = null
    private var camera: Camera? = null
    private var cameraProvider: ProcessCameraProvider? = null

    private lateinit var cameraExecutor: ExecutorService

    // EIS mode (Camera2 API)
    private var eisMode = CameraMetadata.CONTROL_VIDEO_STABILIZATION_MODE_OFF

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        cameraExecutor = Executors.newSingleThreadExecutor()
    }

    override fun onCreateView(
        inflater: LayoutInflater,
        container: ViewGroup?,
        savedInstanceState: Bundle?
    ): View {
        _binding = FragmentCameraBinding.inflate(inflater, container, false)
        return binding.root
    }

    override fun onViewCreated(view: View, savedInstanceState: Bundle?) {
        super.onViewCreated(view, savedInstanceState)

        setupEisControls()
        setupCaptureControls()
        observeViewModel()

        if (allPermissionsGranted()) {
            startCamera()
        } else {
            requestPermissions()
        }
    }

    override fun onDestroy() {
        super.onDestroy()
        try {
            cameraProvider?.unbindAll()
        } catch (_: Exception) {}
        cameraExecutor.shutdown()
    }

    override fun onDestroyView() {
        super.onDestroyView()
        _binding = null
    }

    private fun setupEisControls() {
        binding.eisSwitch.setOnCheckedChangeListener { _, isChecked ->
            viewModel.toggleEis(isChecked)
            updateEisUI(isChecked)
            // Update debug info immediately
            updateDebugInfo(camera, isChecked)
            // Rebind camera to apply new stabilization option reliably
            if (allPermissionsGranted()) startCamera()
        }
    }

    private fun updateEisUI(eisEnabled: Boolean) {
        binding.eisSwitch.text = if (eisEnabled) {
            getString(R.string.eis_enabled)
        } else {
            getString(R.string.eis_disabled)
        }

        // FIX: setBackgroundColor needs actual color int, not R.color id
        binding.eisIndicator.setBackgroundColor(
            ContextCompat.getColor(
                requireContext(),
                if (eisEnabled) R.color.eis_on else R.color.eis_off
            )
        )
    }

    private fun setupCaptureControls() {
        binding.btnCapturePhoto.setOnClickListener {
            viewModel.capturePhoto(imageCapture)
        }

        binding.btnRecordVideo.setOnClickListener {
            if (viewModel.isRecording.value == true) {
                viewModel.stopRecording()
            } else {
                viewModel.startRecording(videoCapture)
            }
        }
    }

    private fun observeViewModel() {
        viewModel.eisEnabled.observe(viewLifecycleOwner) { eisEnabled ->
            updateEisUI(eisEnabled)
        }

        viewModel.isRecording.observe(viewLifecycleOwner) { isRecording ->
            updateRecordingUI(isRecording)
        }

        viewModel.message.observe(viewLifecycleOwner) { message ->
            if (message.isNotEmpty()) showMessage(message)
        }
    }

    private fun updateRecordingUI(isRecording: Boolean) {
        binding.recordingIndicator.visibility = if (isRecording) View.VISIBLE else View.GONE

        binding.btnRecordVideo.text = if (isRecording) {
            getString(R.string.stop_recording)
        } else {
            getString(R.string.start_recording)
        }

        val iconRes = if (isRecording) R.drawable.ic_recording else R.drawable.ic_video
        binding.btnRecordVideo.setIconResource(iconRes)
    }

    private fun showMessage(message: String) {
        binding.messageText.text = message
        binding.messageText.visibility = View.VISIBLE
        viewLifecycleOwner.lifecycleScope.launch {
            delay(2500)
            if (_binding != null) binding.messageText.visibility = View.GONE
        }
    }

    private fun allPermissionsGranted() = REQUIRED_PERMISSIONS.all {
        ContextCompat.checkSelfPermission(requireContext(), it) == PackageManager.PERMISSION_GRANTED
    }

    private fun requestPermissions() {
        ActivityCompat.requestPermissions(
            requireActivity(),
            REQUIRED_PERMISSIONS,
            REQUEST_CODE_PERMISSIONS
        )
    }

    override fun onRequestPermissionsResult(
        requestCode: Int,
        permissions: Array<String>,
        grantResults: IntArray
    ) {
        if (requestCode == REQUEST_CODE_PERMISSIONS) {
            if (allPermissionsGranted()) {
                startCamera()
            } else {
                viewModel.showMessage("Permissions not granted.")
            }
        }
    }

    private fun startCamera() {
        Log.d(TAG, "Starting camera...")
        binding.debugInfo.text = "📷 Camera: Starting..."
        val cameraProviderFuture = ProcessCameraProvider.getInstance(requireContext())

        cameraProviderFuture.addListener({
            try {
                cameraProvider = cameraProviderFuture.get()

                // IMPORTANT: unbind before rebinding (avoid duplicates / freeze)
                cameraProvider?.unbindAll()

                val eisEnabled = viewModel.eisEnabled.value ?: false
                eisMode = if (eisEnabled) {
                    CameraMetadata.CONTROL_VIDEO_STABILIZATION_MODE_ON
                } else {
                    CameraMetadata.CONTROL_VIDEO_STABILIZATION_MODE_OFF
                }

                // Preview (try apply stabilization option via Camera2Interop)
                val previewBuilder = Preview.Builder()
                applyEisOption(previewBuilder, eisMode)
                val preview = previewBuilder.build().also {
                    it.setSurfaceProvider(binding.cameraPreview.surfaceProvider)
                }

                // Image capture (doesn't really use EIS, but safe)
                val imageCaptureBuilder = ImageCapture.Builder()
                imageCapture = imageCaptureBuilder.build()

                // Video capture (EIS meaningful here)
                val recorder = Recorder.Builder()
                    .setQualitySelector(QualitySelector.from(Quality.HD))
                    .build()

                val videoBuilder = VideoCapture.Builder(recorder)
                applyEisOption(videoBuilder, eisMode)
                videoCapture = videoBuilder.build()

                val cameraSelector = CameraSelector.DEFAULT_BACK_CAMERA

                camera = cameraProvider?.bindToLifecycle(
                    viewLifecycleOwner,
                    cameraSelector,
                    preview,
                    imageCapture,
                    videoCapture
                )

                // Update debug info
                updateDebugInfo(camera, eisEnabled)

                viewModel.showMessage(
                    if (eisEnabled) "Camera ready • EIS ON (if supported)"
                    else "Camera ready • EIS OFF"
                )

            } catch (e: Exception) {
                Log.e(TAG, "Camera start failed", e)
                binding.debugInfo.text = "❌ Camera: FAILED\n${e.localizedMessage}"
                viewModel.showMessage("Camera init failed: ${e.localizedMessage}")
            }
        }, ContextCompat.getMainExecutor(requireContext()))
    }

    private fun updateDebugInfo(camera: Camera?, eisEnabled: Boolean) {
        try {
            val cameraInfo = camera?.cameraInfo
            val debugText = buildString {
                append("📷 Camera: ")
                append(if (camera != null) "READY" else "NOT READY")
                append("\n")
                append("🎥 EIS: ")
                append(if (eisEnabled) "ON" else "OFF")
                cameraInfo?.let {
                    append("\n")
                    append("🔍 Lens: BACK")
                }
            }
            binding.debugInfo.text = debugText
        } catch (e: Exception) {
            Log.w(TAG, "Failed to update debug info", e)
            binding.debugInfo.text = "Camera: ${if (camera != null) "READY" else "NOT READY"}"
        }
    }

    /**
     * Apply Camera2 stabilization option safely.
     * On emulator / unsupported devices this may be ignored.
     */
    private fun <T> applyEisOption(builder: T, mode: Int) {
        try {
            when (builder) {
                is Preview.Builder -> {
                    val ext = Camera2Interop.Extender(builder)
                    ext.setCaptureRequestOption(
                        CaptureRequest.CONTROL_VIDEO_STABILIZATION_MODE,
                        mode
                    )
                }
                is VideoCapture.Builder<*> -> {
                    val ext = Camera2Interop.Extender(builder)
                    ext.setCaptureRequestOption(
                        CaptureRequest.CONTROL_VIDEO_STABILIZATION_MODE,
                        mode
                    )
                }
                // ImageCapture usually doesn't benefit; skip
            }
        } catch (t: Throwable) {
            // Do not crash; just log.
            Log.w(TAG, "EIS option not applied (unsupported?): ${t.message}")
        }
    }

    companion object {
        private const val TAG = "CameraFragment"
        private const val REQUEST_CODE_PERMISSIONS = 10
        private val REQUIRED_PERMISSIONS = arrayOf(
            Manifest.permission.CAMERA,
            Manifest.permission.RECORD_AUDIO
        )
    }
}
