<template>
   
  <header class="border-b border-grays-200 dark:border-gray-700 bg-white dark:bg-gray-900 w-full">
    <div class="container mx-auto">
      <nav class="p-4 flex items-center justify-between">
        <div class="text-lg font-medium">
          <Link :href="route('listing.index')">Listings</Link>
        </div>
        <div class="text-xl text-indigo-600 dark:text-indigo-200 font-bold text-center">
          <Link :href="route('listing.index')">LaraZillow</Link>
        </div>
        <div class="">
          <Link :href="route('listing.create')" class="btn-primary">+ New Listing</Link>
        </div>
      </nav>
    </div>
  </header>

  <main class="container mx-auto p-8">
    <div v-if="flashSuccess" class="mb-4 border rounded-md shadow-sm border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900 p-2 text-center font-medium">
    {{flashSuccess}}
  </div>
  
  <slot></slot> 
  </main>
  
</template> 

<script setup>
    import { computed } from 'vue'
    import {Link, usePage} from '@inertiajs/vue3'
    

    //page.props.flash.success
    const page = usePage();
    const flashSuccess = computed(
      () => page.props.flash.success, //makes it easier drpd nk kne tulis page.props.flash.success pnjg pnjg tu
    )
    //kalau guna usePage je .value tk yah
    //kalau guna computed .value tu kene ada
   // import {ref} from 'vue'

 
</script>


