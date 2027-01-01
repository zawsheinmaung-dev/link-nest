<script setup>
import Mainlayout from '../Layouts/Mainlayout.vue';
import Postscard from './Components/Postscard.vue';

defineOptions({
    name:'PostShow',
    layout:Mainlayout
})

const props=defineProps({
    post:Object
})
</script>

<template>
    <div>
        <Postscard :post="post" :is-show="true"/>
    </div>
</template>