<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    BriefcaseBusiness,
    GraduationCap,
    Home,
    MessageCircleCheckIcon,
    NotebookText,
    Presentation,
    UserPlus,
} from "lucide-vue-next";
import { computed } from "vue";

defineOptions({
    name: "ProfileIndex",
});

const page = usePage();
const user = computed(() => page.props.user);
const activeLink = computed(() => page.url);
</script>
<template>
    <div>
        <div class="flex flex-col gap-3">
            <div class="rounded-2xl shadow-sm border border-gray-200 pb-5">
                <div class="w-full rounded-2xl relative h-40 bg-purple-100">
                    <img
                        :src="user?.profile?.pic"
                        alt="img"
                        class="absolute left-10 -bottom-15 block w-30 h-30 border rounded-full object-cover"
                    />
                </div>
                <div class="flex justify-end items-center gap-2">
                    <button
                        class="cursor-pointer p-3 rounded-2xl hover:bg-[#EDE9FE]"
                    >
                        <MessageCircleCheckIcon
                            :size="20"
                            :stroke-width="2"
                            class="inline me-1"
                        />
                        <span class="hidden md:inline">Message</span>
                    </button>
                    <button
                        class="cursor-pointer p-3 rounded-2xl hover:bg-[#EDE9FE]"
                    >
                        <UserPlus
                            :size="20"
                            :stroke-width="2"
                            class="inline me-1"
                        />
                        <span class="hidden md:inline">Follow</span>
                    </button>
                </div>
                <div class="px-10 mt-5">
                    <h3>{{ user?.profile?.name }}</h3>
                    <!-- <p>Title</p> -->
                    <span class="inline">{{
                        user?.profile?.location ?? "-"
                    }}</span>
                    |
                    <a
                        class="inline font-bold"
                        :href="user?.profile?.website"
                        >{{ user?.profile?.website ?? "-" }}</a
                    >
                </div>
            </div>
            <div
                class="flex justify-around rounded-2xl p-2 shadow-sm border border-gray-200"
            >
                <Link
                    href="/profiles"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE]"
                    :class="activeLink === '/profiles' ? 'bg-[#ade2d1] ' : ''"
                >
                    <Home :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Home</span>
                </Link>
                <Link
                    href="/skills"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE]"
                    :class="activeLink === '/skills' ? 'bg-[#ade2d1] ' : ''"
                >
                    <NotebookText :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Skill</span>
                </Link>
                <Link
                    href="/experiences"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE]"
                    :class="
                        activeLink === '/experiences' ? 'bg-[#ade2d1] ' : ''
                    "
                >
                    <BriefcaseBusiness
                        :size="20"
                        :scale="2"
                        class="inline me-1"
                    />
                    <span class="hidden md:inline">Experiences</span>
                </Link>
                <Link
                    href="/educations"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE]"
                    :class="activeLink === '/educations' ? 'bg-[#ade2d1] ' : ''"
                >
                    <GraduationCap :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Education</span>
                </Link>
                <Link
                    href="/projects"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE]"
                    :class="activeLink === '/projects' ? 'bg-[#ade2d1] ' : ''"
                >
                    <Presentation :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Project</span>
                </Link>
            </div>
            <div class="shadow-sm border border-gray-200 rounded-2xl">
                <slot />
            </div>
        </div>
    </div>
</template>
