<template>
  <div class="mb-4 flex items-center justify-between">
    <h1 class="text-xl font-semibold text-slate-900">
      <slot name="title" />
    </h1>
    <div class="flex items-center gap-2">
      <slot name="actions" />
    </div>
  </div>
</template>
