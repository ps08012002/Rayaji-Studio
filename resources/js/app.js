import { createApp } from 'vue';
import App from './App.vue';

const root = document.getElementById('app');
const dataScript = document.getElementById('profile-data');

if (root) {
    const profileData = dataScript?.textContent ? JSON.parse(dataScript.textContent) : {};
    createApp(App, { profile: profileData }).mount(root);
}
