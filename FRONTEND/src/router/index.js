import { createRouter, createWebHistory } from "vue-router";
import { isAuthenticated } from "../services/api";
import LoginView from "../view/LoginView.vue";
import DashboardView from "../view/DashboardView.vue";
import InstallmentView from "../view/InstallmentView.vue";
import ValidationView from "../view/ValidationView.vue";
import InstallmentDetailView from "../view/InstallmentDetailView.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      redirect: "/login",
    },
    {
      path: "/login",
      name: "login",
      component: LoginView,
      meta: { guessOnly: true },
    },
    {
      path: "/validations",
      name: "validation",
      component: ValidationView,
      meta: { requiresAuth: true },
    },
    {
      path: "/dashboard",
      name: "dashboard",
      component: DashboardView,
      meta: { requiresAuth: true },
    },
    {
      path: "/installments",
      name: "installment",
      component: InstallmentView,
      meta: { requiresAuth: true },
    },
    {
      path: "/installments/:id",
      name: "installmentDetail",
      component: InstallmentDetailView,
      meta: { requiresAuth: true },
    },
  ],
});

// router.beforeEach((to) => {
//   const authenticated = isAuthenticated();
//   if (to.meta.guessOnly && authenticated) {
//     return { name: dashboard };
//   }
//   if (to.meta.requiresAuth && !authenticated) {
//     return {
//       name: "login",
//       query: { redirect: to.fullPath },
//     };
//   }
// });

export default router;
