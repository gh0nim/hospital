<script setup>
    import { ref } from 'vue'
    const count = ref(0)
</script>

<template>
  the counter:  {{ count }}

<div>
    <button class="btn btn-sm btn-success" @click="count++">
        Add
    </button>
</div>
</template>
