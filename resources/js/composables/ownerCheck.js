import { usePage } from "@inertiajs/vue3";
import { computed } from "vue";

export function isOwner() {
    const page = usePage();
    const authUser = computed(() => page.props.auth);
    function owner(user) {
        return authUser.value?.id === user?.id;
    }

    return { owner };
}
