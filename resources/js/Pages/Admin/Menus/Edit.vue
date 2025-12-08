<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  menu: Object,
  pages: Array,
  posts: Array,
})

const menuForm = useForm({
  name: props.menu.name,
  location: props.menu.location,
  _method: 'PUT',
})

const itemForm = useForm({
  title: '',
  url: '',
  target: '_self',
  parent_id: null,
})

const editingItem = ref(null)
const showAddForm = ref(false)
const selectedItemType = ref('custom')
const selectedResource = ref(null)
const draggedItem = ref(null)

// Flatten all items including children for drag operations
const allItems = computed(() => {
  const flatten = (items, parentId = null) => {
    let result = []
    items.forEach(item => {
      result.push({ ...item, parent_id: parentId })
      if (item.children && item.children.length > 0) {
        result = result.concat(flatten(item.children, item.id))
      }
    })
    return result
  }
  return flatten(props.menu.items || [])
})

const updateMenu = () => {
  menuForm.post(route('admin.menus.update', props.menu.id), {
    preserveScroll: true,
  })
}

const deleteMenu = () => {
  if (confirm('Yakin ingin menghapus menu ini? Semua item akan dihapus.')) {
    useForm({}).delete(route('admin.menus.destroy', props.menu.id))
  }
}

const addItem = () => {
  if (selectedItemType.value === 'page' && selectedResource.value) {
    const page = props.pages.find(p => p.id === selectedResource.value)
    itemForm.title = page.title
    itemForm.url = `/halaman/${page.id}`
  } else if (selectedItemType.value === 'post' && selectedResource.value) {
    const post = props.posts.find(p => p.id === selectedResource.value)
    itemForm.title = post.title
    itemForm.url = `/berita/${post.id}`
  }

  itemForm.post(route('admin.menus.add-item', props.menu.id), {
    preserveScroll: true,
    onSuccess: () => {
      itemForm.reset()
      selectedResource.value = null
      showAddForm.value = false
    },
  })
}

const startEdit = (item) => {
  editingItem.value = {
    id: item.id,
    title: item.title,
    url: item.url,
    target: item.target || '_self',
  }
}

const saveEdit = () => {
  useForm(editingItem.value).post(route('admin.menus.update-item', editingItem.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      editingItem.value = null
    },
  })
}

const deleteItem = (itemId) => {
  if (confirm('Yakin ingin menghapus item ini?')) {
    useForm({}).delete(route('admin.menus.delete-item', itemId), {
      preserveScroll: true,
    })
  }
}

const handleDragStart = (item) => {
  draggedItem.value = item
}

const handleDrop = (targetItem) => {
  if (!draggedItem.value || draggedItem.value.id === targetItem.id) return

  // Simple reordering logic - move dragged item next to target
  const items = allItems.value.map((item, index) => ({
    id: item.id,
    order: index,
    parent_id: item.parent_id,
  }))

  useForm({ items }).post(route('admin.menus.update-order', props.menu.id), {
    preserveScroll: true,
    onSuccess: () => {
      draggedItem.value = null
    },
  })
}
</script>

<template>
  <Head :title="`Edit Menu: ${menu.name}`" />
  
  <AdminLayout>
    <div class="p-4 md:p-6">
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
          <Link 
            :href="route('admin.menus.index')"
            class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
          </Link>
          <h1 class="text-2xl font-bold text-gray-900">Edit Menu: {{ menu.name }}</h1>
        </div>
        <button
          @click="deleteMenu"
          class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors"
        >
          Hapus Menu
        </button>
      </div>

      <div v-if="$page.props.flash?.success" class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        {{ $page.props.flash.success }}
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Menu Settings -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-semibold text-gray-900">Pengaturan Menu</h3>
            
            <form @submit.prevent="updateMenu" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Menu</label>
                <input 
                  v-model="menuForm.name"
                  type="text"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                <select 
                  v-model="menuForm.location"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                >
                  <option value="header">Header</option>
                  <option value="footer">Footer</option>
                  <option value="sidebar">Sidebar</option>
                </select>
              </div>
              <button 
                type="submit"
                :disabled="menuForm.processing"
                class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
              >
                Simpan Pengaturan
              </button>
            </form>

            <!-- Add Item Form -->
            <div class="pt-6 border-t border-gray-200">
              <button
                @click="showAddForm = !showAddForm"
                class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Item
              </button>

              <div v-if="showAddForm" class="mt-4 space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Item</label>
                  <select 
                    v-model="selectedItemType"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  >
                    <option value="custom">Link Custom</option>
                    <option value="page">Halaman</option>
                    <option value="post">Berita</option>
                  </select>
                </div>

                <div v-if="selectedItemType === 'page'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Halaman</label>
                  <select 
                    v-model="selectedResource"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  >
                    <option :value="null">-- Pilih Halaman --</option>
                    <option v-for="page in pages" :key="page.id" :value="page.id">{{ page.title }}</option>
                  </select>
                </div>

                <div v-else-if="selectedItemType === 'post'">
                  <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Berita</label>
                  <select 
                    v-model="selectedResource"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  >
                    <option :value="null">-- Pilih Berita --</option>
                    <option v-for="post in posts" :key="post.id" :value="post.id">{{ post.title }}</option>
                  </select>
                </div>

                <div v-else>
                  <div class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                      <input 
                        v-model="itemForm.title"
                        type="text"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                      />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">URL</label>
                      <input 
                        v-model="itemForm.url"
                        type="text"
                        placeholder="/tentang"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                      />
                    </div>
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Target</label>
                  <select 
                    v-model="itemForm.target"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  >
                    <option value="_self">Tab yang sama</option>
                    <option value="_blank">Tab baru</option>
                  </select>
                </div>

                <div class="flex gap-2">
                  <button
                    @click="addItem"
                    :disabled="itemForm.processing"
                    class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors disabled:opacity-50"
                  >
                    Tambah
                  </button>
                  <button
                    @click="showAddForm = false"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50"
                  >
                    Batal
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Menu Items -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Menu</h3>

            <div v-if="!menu.items || menu.items.length === 0" class="text-center py-12 text-gray-600">
              <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
              <p>Belum ada item menu. Klik "Tambah Item" untuk mulai.</p>
            </div>

            <div v-else class="space-y-2">
              <!-- Parent Items -->
              <div
                v-for="item in menu.items"
                :key="item.id"
                draggable="true"
                @dragstart="handleDragStart(item)"
                @drop="handleDrop(item)"
                @dragover.prevent
                class="border border-gray-200 rounded-lg overflow-hidden"
              >
                <div class="p-4 bg-gray-50 hover:bg-gray-100 cursor-move">
                  <div v-if="editingItem && editingItem.id === item.id" class="space-y-3">
                    <input 
                      v-model="editingItem.title"
                      type="text"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    />
                    <input 
                      v-model="editingItem.url"
                      type="text"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    />
                    <div class="flex gap-2">
                      <button
                        @click="saveEdit"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
                      >
                        Simpan
                      </button>
                      <button
                        @click="editingItem = null"
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50"
                      >
                        Batal
                      </button>
                    </div>
                  </div>
                  <div v-else class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                      </svg>
                      <div>
                        <div class="font-medium text-gray-900">{{ item.title }}</div>
                        <div class="text-sm text-gray-600">{{ item.url }}</div>
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <button
                        @click="startEdit(item)"
                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                      </button>
                      <button
                        @click="deleteItem(item.id)"
                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Children Items -->
                <div v-if="item.children && item.children.length > 0" class="pl-8 py-2 bg-white space-y-2">
                  <div
                    v-for="child in item.children"
                    :key="child.id"
                    class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100"
                  >
                    <div v-if="editingItem && editingItem.id === child.id" class="space-y-3">
                      <input 
                        v-model="editingItem.title"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                      />
                      <input 
                        v-model="editingItem.url"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                      />
                      <div class="flex gap-2">
                        <button
                          @click="saveEdit"
                          class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
                        >
                          Simpan
                        </button>
                        <button
                          @click="editingItem = null"
                          class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                          Batal
                        </button>
                      </div>
                    </div>
                    <div v-else class="flex items-center justify-between">
                      <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <div>
                          <div class="text-sm font-medium text-gray-900">{{ child.title }}</div>
                          <div class="text-xs text-gray-600">{{ child.url }}</div>
                        </div>
                      </div>
                      <div class="flex gap-2">
                        <button
                          @click="startEdit(child)"
                          class="p-1 text-blue-600 hover:bg-blue-50 rounded"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                          </svg>
                        </button>
                        <button
                          @click="deleteItem(child.id)"
                          class="p-1 text-red-600 hover:bg-red-50 rounded"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
