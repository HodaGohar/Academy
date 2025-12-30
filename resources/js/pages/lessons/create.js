import axios from 'axios';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('lesson-form');
    const addBtn = document.getElementById('add-video');
    const wrapper = document.querySelector('#videos-wrapper .grid');
    let videoIndex = 1;

    addBtn.addEventListener('click', () => {
        const div = document.createElement('div');
        div.classList.add('video-input', 'border', 'p-4', 'rounded-md', 'bg-slate-100', 'dark:bg-slate-700', 'relative');

        div.innerHTML = `
            <input type="hidden" name="content[${videoIndex}][type]" value="youtube" class="video-type">
            
            <div class="mb-2">
                <label class="block text-sm font-medium mb-1">نوع الفيديو</label>
                <select name="content[${videoIndex}][source]" class="video-source w-full h-10 px-2 rounded-md border">
                    <option value="youtube">يوتيوب</option>
                    <option value="media">من الميديا</option>
                </select>
            </div>

            <div class="mb-2">
                <input type="text" name="content[${videoIndex}][name]" placeholder="اسم الفيديو"
                    class="w-full h-10 px-3 rounded-md border">
            </div>

            <div class="mb-2 youtube-input">
                <input type="url" name="content[${videoIndex}][youtube_link]" placeholder="رابط اليوتيوب"
                    class="w-full h-10 px-3 rounded-md border">
            </div>

            <div class="mb-2 media-input hidden">
                <input type="file" name="content[${videoIndex}][media_file]"
                    class="w-full h-10 px-3 rounded-md border bg-white dark:bg-slate-600 text-sm">
            </div>

            <button type="button" class="remove-video absolute top-2 left-2 text-red-500 hover:text-red-700 text-sm">✖</button>
        `;

        wrapper.appendChild(div);

        const typeInput = div.querySelector('.video-type');
        const sourceSelect = div.querySelector('.video-source');
        const youtubeInput = div.querySelector('.youtube-input');
        const mediaInput = div.querySelector('.media-input');

        sourceSelect.addEventListener('change', () => {
            const selected = sourceSelect.value;

            if (selected === 'youtube') {
                youtubeInput.classList.remove('hidden');
                mediaInput.classList.add('hidden');
                typeInput.value = 'youtube';
            } else {
                youtubeInput.classList.add('hidden');
                mediaInput.classList.remove('hidden');
                typeInput.value = 'media';
            }
        });

        div.querySelector('.remove-video').addEventListener('click', () => {
            div.remove();
        });

        videoIndex++;
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);

        try {
            const response = await axios.post('/api/lessons/store', formData);
            console.log(response.data);
            form.reset();
            wrapper.innerHTML = '';
        } catch (error) {
            console.error(error);
        }
    });
});
