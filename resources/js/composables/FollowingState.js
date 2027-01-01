import { ref } from "vue";
import followingService from "../Services/FollowingService";

export default function FollowingState(isFollwing =false)
{
    const isFollowing=ref(isFollwing)
    async function follow(targetId) {
        const res=await followingService.follow(targetId)
        if(res.data.success)
        {
            isFollowing.value=true
        }
        
    }

    async function unFollow(targetId) {
        const res= await followingService.unFollow(targetId)
        if(res.data.success)
        {
            isFollowing.value=false
        }
    }

    return {
        isFollowing,
        follow,
        unFollow
    }
}