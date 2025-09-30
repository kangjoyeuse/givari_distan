<script setup>
const props = defineProps({ variant: { type: String, default: 'primary' }, as: { type: String, default: 'button' }, disabled: Boolean })
const base = 'inline-flex items-center justify-center rounded-md text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none'
const variants = {
  primary: 'bg-indigo-600 text-white hover:bg-indigo-500 focus:ring-indigo-500',
  ghost: 'text-slate-700 hover:bg-slate-100',
  outline: 'border border-slate-300 text-slate-700 hover:bg-slate-50',
}
const tag = props.as
</script>

<template>
  <component :is="tag" :class="[base, variants[variant] || variants.primary, 'px-3 py-2']" :disabled="disabled">
    <slot />
  </component>
  
</template>
