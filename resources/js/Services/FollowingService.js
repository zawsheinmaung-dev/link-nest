import axios from "axios";

const followingService = {
    follow(targetId) {
        return axios.post(`/user/${targetId}/follow`);
    },
    unFollow(targetId) {
        return axios.post(`/user/${targetId}/unfollow`);
    },
};

export default followingService;
