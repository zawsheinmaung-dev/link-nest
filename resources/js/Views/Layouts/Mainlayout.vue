<script setup>
import { ref } from "vue";
import Sidebar from "../Layouts/Sidebar.vue";
import MenuBar from "../Layouts/Menu.vue";
import { Menu } from "lucide-vue-next";

defineOptions({
    name: "MainLayout",
});

const showMenu = ref(false);
</script>

<template>
    <header class="md:hidden border-b p-3 relative inset-0 z-30">
        <button @click="showMenu = !showMenu" class="flex items-center gap-3">
            <Menu /> 
        </button>
        <span>LinkNet</span>
    </header>
    <div class="flex gap-2 min-h-screen">
      
            <Sidebar
                :show-side-bar="showMenu"
                @side-bar="showMenu = !showMenu"
            />
        

        <div class="flex-1 min-w-0">
            <slot />
        </div>
    </div>
</template>
