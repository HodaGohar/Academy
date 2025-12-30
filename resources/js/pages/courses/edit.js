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

    document.getElementById('edit-course-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('/dashboard/courses/1', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        }).then(res => res.json())
            .then(data => {
                alert('تم التعديل بنجاح');
            }).catch(err => {
                console.error('خطأ:', err);
            });
    });
});
