import { createApp, h } from 'vue';
import DataTable from '../../components/DataTable.vue';

const el = document.getElementById('vue-datatable');
if (el) {
    const initial = JSON.parse(el.getAttribute('data-initial'));
    const columns = JSON.parse(el.getAttribute('data-columns'));

    // Hide server-side datatable and show Vue datatable
    const serverDatatable = document.getElementById('server-datatable');
    if (serverDatatable) {
        serverDatatable.style.display = 'none';
    }
    el.style.display = 'block';

    createApp({
        render() {
            return h(DataTable, {
                initial,
                columns,
                searchPlaceholder: 'Search courses...'
            });
        }
    }).mount(el);
}
