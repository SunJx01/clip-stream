import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../pages/HomePage.vue'
import DiscoverPage from '../pages/DiscoverPage.vue'
import FollowingPage from '../pages/FollowingPage.vue'
import SavedPage from '../pages/SavedPage.vue'
import UploadPage from '../pages/UploadPage.vue'
import ProfilePage from '../pages/ProfilePage.vue'
import SignupPage from '../pages/SignupPage.vue'

const routes = [
  { path: '/', component: HomePage, meta: { title: 'For you' } },
  { path: '/discover', component: DiscoverPage, meta: { title: 'Discover' } },
  { path: '/following', component: FollowingPage, meta: { title: 'Following' } },
  { path: '/saved', component: SavedPage, meta: { title: 'Saved videos' } },
  { path: '/upload', component: UploadPage, meta: { title: 'Upload' } },
  { path: '/profile/:id?', component: ProfilePage, meta: { title: 'Profile' } },
  { path: '/signup', component: SignupPage, meta: { title: 'Create account' } }
]

export default createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 })
})