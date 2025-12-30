document.addEventListener('DOMContentLoaded', function () {
    const videoType = document.getElementById('video-type');
    const linkGroup = document.getElementById('video-link-group');
    const uploadGroup = document.getElementById('video-upload-group');

    videoType.addEventListener('change', function () {
        if (this.value === 'upload') {
            linkGroup.classList.add('hidden');
            uploadGroup.classList.remove('hidden');
        } else {
            linkGroup.classList.remove('hidden');
            uploadGroup.classList.add('hidden');
        }
    });

    // Ajax Submission (Example)
    const form = document.getElementById('create-course-form');
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('/dashboard/courses', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
            .then(response => response.json())
            .then(data => {
                alert('تم الحفظ بنجاح');
                // Redirect or reset form
            })
            .catch(error => {
                console.error('خطأ:', error);
            });
    });
});
