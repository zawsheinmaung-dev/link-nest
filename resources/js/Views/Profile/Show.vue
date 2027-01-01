<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    BriefcaseBusiness,
    GraduationCap,
    Home,
    MessageCircleCheckIcon,
    NotebookText,
    Presentation,
    UserMinus,
    UserPlus,
} from "lucide-vue-next";
import { computed, ref } from "vue";
import { isOwner } from "../../composables/ownerCheck";
import Mainlayout from "../Layouts/Mainlayout.vue";
import HomeComponent from "./Home.vue";
import SkillComponent from "./Skill.vue";
import ExperienceComponent from "./Experience.vue";
import EducationComponent from "./Education.vue";
import ProjectComponent from "./Project.vue";
import FollowingState from "../../composables/FollowingState";

defineOptions({
    name: "ProfileIndex",
    layout: Mainlayout,
});

const props = defineProps({
    user: Object,
});
const { owner } = isOwner();
const activeLink = ref("home");
const followState = FollowingState(props.user.is_follow);
const isFollow = followState.isFollowing;

function follow(targetId) {
    if (!isFollow) {
        followState.follow(targetId);
    }else{
        followState.unFollow(targetId)
    }
}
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

                <div
                    class="flex justify-end items-center gap-2"
                    :class="{ invisible: owner(user) }"
                >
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
                        @click="follow(user.id)"
                        class="cursor-pointer p-3 rounded-2xl hover:bg-[#EDE9FE]"
                    >
                        <div v-if="isFollow">
                            <UserMinus
                                :size="20"
                                :stroke-width="2"
                                class="inline me-1"
                            />
                            <span class="hidden md:inline">Unfollow</span>
                        </div>

                        <div v-else>
                            <UserPlus
                                :size="20"
                                :stroke-width="2"
                                class="inline me-1"
                            />
                            <span class="hidden md:inline">Follow</span>
                        </div>
                    </button>
                </div>
                <div class="px-10 mt-5">
                    <h3 class="font-bold">{{ user?.profile?.name }}</h3>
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
                <button
                    @click="activeLink = 'home'"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE] cursor-pointer"
                    :class="activeLink === 'home' ? 'bg-[#ade2d1] ' : ''"
                >
                    <Home :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Home</span>
                </button>
                <button
                    @click="activeLink = 'skills'"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE] cursor-pointer"
                    :class="activeLink === 'skills' ? 'bg-[#ade2d1] ' : ''"
                >
                    <NotebookText :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Skill</span>
                </button>
                <button
                    @click="activeLink = 'experiences'"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE] cursor-pointer"
                    :class="activeLink === 'experiences' ? 'bg-[#ade2d1] ' : ''"
                >
                    <BriefcaseBusiness
                        :size="20"
                        :scale="2"
                        class="inline me-1"
                    />
                    <span class="hidden md:inline">Experiences</span>
                </button>
                <button
                    @click="activeLink = 'educations'"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE] cursor-pointer"
                    :class="activeLink === 'educations' ? 'bg-[#ade2d1] ' : ''"
                >
                    <GraduationCap :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Education</span>
                </button>
                <button
                    @click="activeLink = 'projects'"
                    class="rounded-lg px-3 py-2 hover:bg-[#EDE9FE] cursor-pointer"
                    :class="activeLink === 'projects' ? 'bg-[#ade2d1] ' : ''"
                >
                    <Presentation :size="20" :scale="2" class="inline me-1" />
                    <span class="hidden md:inline">Project</span>
                </button>
            </div>
            <div class="shadow-sm border border-gray-200 rounded-2xl">
                <HomeComponent
                    v-if="activeLink === 'home'"
                    :user="user"
                    :is-owner="owner(user)"
                />
                <SkillComponent
                    v-if="activeLink === 'skills'"
                    :user="user"
                    :is-owner="owner(user)"
                />
                <ExperienceComponent
                    v-if="activeLink === 'experiences'"
                    :user="user"
                    :is-owner="owner(user)"
                />
                <EducationComponent
                    v-if="activeLink === 'educations'"
                    :user="user"
                    :is-owner="owner(user)"
                />
                <ProjectComponent
                    v-if="activeLink === 'projects'"
                    :user="user"
                    :is-owner="owner(user)"
                />
            </div>
        </div>
    </div>
</template>
