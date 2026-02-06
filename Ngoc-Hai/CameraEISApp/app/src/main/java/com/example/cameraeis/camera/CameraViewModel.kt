package com.example.cameraeis.camera

import android.app.Application
import android.net.Uri
import androidx.camera.core.ImageCapture
import androidx.camera.video.Recorder
import androidx.camera.video.VideoCapture
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.viewModelScope
import com.example.cameraeis.utils.MediaFileManager
import kotlinx.coroutines.launch

class CameraViewModel(application: Application) : AndroidViewModel(application) {

    private val mediaFileManager = MediaFileManager(application)

    // EIS State
    private val _eisEnabled = MutableLiveData(false)
    val eisEnabled: LiveData<Boolean> = _eisEnabled

    // Camera State
    private val _isRecording = MutableLiveData(false)
    val isRecording: LiveData<Boolean> = _isRecording

    // Messages
    private val _message = MutableLiveData<String>()
    val message: LiveData<String> = _message

    // Media URI after capture
    private val _capturedMediaUri = MutableLiveData<Uri?>()
    val capturedMediaUri: LiveData<Uri?> = _capturedMediaUri

    fun toggleEis(enabled: Boolean) {
        _eisEnabled.value = enabled
        _message.value = if (enabled) "EIS đã bật" else "EIS đã tắt"
    }

    fun showMessage(message: String) {
        _message.value = message
    }

    fun capturePhoto(imageCapture: ImageCapture?) {
        if (imageCapture == null) {
            _message.value = "Camera not ready"
            return
        }

        viewModelScope.launch {
            try {
                val eisState = eisEnabled.value ?: false
                val uri = mediaFileManager.capturePhoto(imageCapture, eisState)
                _capturedMediaUri.value = uri
                _message.value = "Ảnh đã lưu với EIS ${if (eisState) "BẬT" else "TẮT"}"
            } catch (e: Exception) {
                _message.value = "Lỗi chụp ảnh: ${e.localizedMessage}"
            }
        }
    }

    fun startRecording(videoCapture: VideoCapture<Recorder>?) {
        if (videoCapture == null) {
            _message.value = "Camera not ready"
            return
        }

        viewModelScope.launch {
            try {
                val eisState = eisEnabled.value ?: false
                mediaFileManager.startVideoRecording(videoCapture, eisState)
                _isRecording.value = true
                _message.value = "Bắt đầu quay video với EIS ${if (eisState) "BẬT" else "TẮT"}"
            } catch (e: Exception) {
                _message.value = "Lỗi bắt đầu quay: ${e.localizedMessage}"
                _isRecording.value = false
            }
        }
    }

    fun stopRecording() {
        viewModelScope.launch {
            try {
                val uri = mediaFileManager.stopVideoRecording()
                _isRecording.value = false
                _capturedMediaUri.value = uri
                val eisState = eisEnabled.value ?: false
                _message.value = "✅ Video đã lưu với EIS ${if (eisState) "BẬT" else "TẮT"}"
            } catch (e: Exception) {
                _message.value = "❌ Lỗi dừng quay: ${e.localizedMessage}"
                _isRecording.value = false
            }
        }
    }

    override fun onCleared() {
        super.onCleared()
        // Ensure recording is stopped when ViewModel is cleared
        if (isRecording.value == true) {
            viewModelScope.launch {
                try {
                    mediaFileManager.stopVideoRecording()
                } catch (e: Exception) {
                    // Ignore errors during cleanup
                }
            }
        }
    }
}
