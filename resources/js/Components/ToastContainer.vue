<script setup>
import { useToast } from '@/Composables/Toast'
import Toast from '@/Components/Toast.vue'

const { toasts, removeToast } = useToast()
</script>

<template>
  <Teleport to="body">
    <div class="fixed top-4 right-4 z-50 space-y-2 max-w-sm w-full pointer-events-none">
      <TransitionGroup
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-x-2 opacity-0"
        enter-to-class="translate-x-0 opacity-100"
        leave-active-class="transition duration-300 ease-in"
        leave-from-class="translate-x-0 opacity-100"
        leave-to-class="translate-x-2 opacity-0"
      >
        <Toast
          v-for="toast in toasts"
          :key="toast.id"
          v-bind="toast"
          @close="removeToast(toast.id)"
          class="pointer-events-auto"
        />
      </TransitionGroup>
    </div>
  </Teleport>
</template>
