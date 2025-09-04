<template>
  <div>Index</div> 
  <Link href="/hello">
    Show Page
  </Link> 
  <div>
    The message is {{ message }}
  </div>
</template>

<script setup>
import {Link} from '@inertiajs/vue3' //should be atas di defineprops
defineProps({
    message: String
    })
</script>

