import {createRouter, createWebHistory} from "vue-router";
import MainPage from "@/pages/MainPage.vue";
import TaskListPage from "@/pages/TaskListPage.vue";
import TaskPage from "@/pages/TaskPage.vue";

const routes = [
  {
    path: '/',
    component: MainPage,
  },
  {
    path: '/task-list',
    component: TaskListPage,
  },
  {
    path: '/task/:id',
    component: TaskPage,
  },
  {
    path: '/profile',
    component: MainPage,
  },
  {
    path: '/exit',
    component: MainPage,
  },
  {
    path: '/settings',
    component: MainPage,
  },
];

const router = createRouter({
  routes,
  history: createWebHistory(),
})

export default router;