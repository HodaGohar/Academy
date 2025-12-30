<template>
  <div>
    <form @submit.prevent="onSearch" class="mb-4 flex flex-wrap gap-2 items-center">
      <input v-model="search" type="text" :placeholder="searchPlaceholder" class="border rounded px-3 py-2 w-64" />
      <button type="submit" class="bg-violet-600 text-white px-4 py-2 rounded">Search</button>
    </form>
    <div class="overflow-x-auto rounded shadow">
      <table class="min-w-full bg-white dark:bg-slate-900">
        <thead>
          <tr>
            <th v-for="col in columns" :key="col.field" class="px-4 py-2 border-b text-left">{{ col.label }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td :colspan="columns.length" class="text-center py-4">Loading...</td>
          </tr>
          <tr v-else-if="rows.length === 0">
            <td :colspan="columns.length" class="text-center py-4">No data found.</td>
          </tr>
          <tr v-for="row in rows" :key="row.id">
            <td v-for="col in columns" :key="col.field" class="px-4 py-2 border-b">{{ row[col.field] }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="meta && meta.last_page > 1" class="mt-4 flex justify-center gap-2">
      <button :disabled="meta.current_page === 1" @click="goToPage(meta.current_page - 1)" class="px-3 py-1 rounded bg-gray-200 disabled:opacity-50">Prev</button>
      <button v-for="page in pages" :key="page" @click="goToPage(page)" :class="['px-3 py-1 rounded', page === meta.current_page ? 'bg-violet-600 text-white' : 'bg-gray-200']">{{ page }}</button>
      <button :disabled="meta.current_page === meta.last_page" @click="goToPage(meta.current_page + 1)" class="px-3 py-1 rounded bg-gray-200 disabled:opacity-50">Next</button>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    API:{type:String,required:true},
    columns: { type: Array, required: true },
    searchPlaceholder: { type: String, default: 'Search...' },
  },
  data() {
    return {
      rows: [],
      meta: {},
      search: '',
      loading: false,
    };
  },
  computed: {
    pages() {
      if (!this.meta.last_page) return [];
      let arr = [];
      for (let i = 1; i <= this.meta.last_page; i++) arr.push(i);
      return arr;
    },
  },
  methods: {
    async fetchData(page = 1) {
      this.loading = true;
    //   let url = `${this.API}/?page=${page}`;
      let url = `/api/courses/index?page=${page}`;
      if (this.search) url += `&search=${encodeURIComponent(this.search)}`;
      try {
        const res = await fetch(url);
        const data = await res.json();
        this.rows = data.data || [];
        this.meta = data.meta || {};
      } catch (e) {
        this.rows = [];
        this.meta = {};
      }
      this.loading = false;
    },
    onSearch() {
      this.fetchData(1);
    },
    goToPage(page) {
      this.fetchData(page);
    },
  },
  mounted() {
    this.fetchData(1);
  },
};
</script>
