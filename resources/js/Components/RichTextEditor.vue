<script setup>
import { ref, onMounted, watch } from 'vue'
import Quill from 'quill'
import 'quill/dist/quill.snow.css'

const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  },
  placeholder: {
    type: String,
    default: 'Tulis konten di sini...'
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue'])

const editorRef = ref(null)
let quill = null

const toolbarOptions = [
  [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
  [{ 'font': [] }],
  [{ 'size': ['small', false, 'large', 'huge'] }],
  
  ['bold', 'italic', 'underline', 'strike'],
  [{ 'color': [] }, { 'background': [] }],
  
  [{ 'list': 'ordered'}, { 'list': 'bullet' }],
  [{ 'indent': '-1'}, { 'indent': '+1' }],
  [{ 'align': [] }],
  
  ['blockquote', 'code-block'],
  ['link', 'image', 'video'],
  
  ['clean']
]

onMounted(() => {
  quill = new Quill(editorRef.value, {
    theme: 'snow',
    placeholder: props.placeholder,
    readOnly: props.disabled,
    modules: {
      toolbar: toolbarOptions
    }
  })

  // Set initial content
  if (props.modelValue) {
    quill.root.innerHTML = props.modelValue
  }

  // Listen for text changes
  quill.on('text-change', () => {
    const html = quill.root.innerHTML
    emit('update:modelValue', html === '<p><br></p>' ? '' : html)
  })
})

// Watch for external changes
watch(() => props.modelValue, (newValue) => {
  if (quill && newValue !== quill.root.innerHTML) {
    quill.root.innerHTML = newValue || ''
  }
})

// Watch for disabled prop changes
watch(() => props.disabled, (newValue) => {
  if (quill) {
    quill.enable(!newValue)
  }
})
</script>

<template>
  <div class="rich-text-editor">
    <div ref="editorRef" class="min-h-[300px]"></div>
  </div>
</template>

<style>
.rich-text-editor .ql-container {
  font-size: 16px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.rich-text-editor .ql-editor {
  min-height: 300px;
}

.rich-text-editor .ql-editor.ql-blank::before {
  font-style: normal;
  color: #9ca3af;
}

.rich-text-editor .ql-toolbar {
  background-color: #f9fafb;
  border-top-left-radius: 0.5rem;
  border-top-right-radius: 0.5rem;
  border: 1px solid #e5e7eb;
}

.rich-text-editor .ql-container {
  border-bottom-left-radius: 0.5rem;
  border-bottom-right-radius: 0.5rem;
  border: 1px solid #e5e7eb;
  border-top: none;
}

.rich-text-editor .ql-editor:focus {
  outline: none;
}
</style>
