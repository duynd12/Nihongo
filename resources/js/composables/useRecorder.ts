import { onBeforeUnmount, ref } from 'vue';

/**
 * Records the learner's voice. The recording stays in this browser tab: it is never
 * uploaded and is gone when the learner leaves or records again.
 */
export function useRecorder() {
    const url = ref<string | null>(null);
    const recording = ref(false);
    const error = ref<string | null>(null);
    let recorder: MediaRecorder | null = null;
    let timer: ReturnType<typeof setTimeout> | undefined;
    let gone = false;

    function clear() {
        if (url.value !== null) {
            URL.revokeObjectURL(url.value);
            url.value = null;
        }
    }

    async function start() {
        error.value = null;
        if (
            !navigator.mediaDevices?.getUserMedia ||
            typeof MediaRecorder === 'undefined'
        ) {
            error.value = 'Trình duyệt này không thu âm được.';

            return;
        }

        let stream: MediaStream;
        try {
            stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        } catch (reason) {
            error.value =
                reason instanceof DOMException &&
                reason.name === 'NotAllowedError'
                    ? 'Bạn chưa cho phép dùng micro. Bấm biểu tượng bên trái địa chỉ trang để bật lại.'
                    : 'Không tìm thấy micro.';

            return;
        }
        const release = () =>
            stream.getTracks().forEach((track) => track.stop());
        if (gone) {
            release();

            return;
        }

        const chunks: Blob[] = [];
        recorder = new MediaRecorder(stream);
        recorder.ondataavailable = (event) => chunks.push(event.data);
        recorder.onstop = () => {
            release();
            clearTimeout(timer);
            recording.value = false;
            if (!gone) {
                clear();
                url.value = URL.createObjectURL(
                    new Blob(chunks, { type: recorder?.mimeType }),
                );
            }
        };
        recorder.start();
        recording.value = true;
        timer = setTimeout(stop, 15_000);
    }

    function stop() {
        if (recorder?.state === 'recording') {
            recorder.stop();
        }
    }

    onBeforeUnmount(() => {
        gone = true;
        stop();
        clear();
    });

    return { url, recording, error, start, stop };
}
