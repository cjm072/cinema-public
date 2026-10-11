import { createRouter, createWebHistory } from 'vue-router'

// lazy-loaded views
const Login = () => import('@/views/Login.vue')
const Home = () => import('@/views/Home.vue')
const Movie = () => import('@/views/MovieDetails.vue')
const Showtimes = () => import('@/views/ShowtimePage.vue')
const Seats = () => import('@/views/SeatSelectionPage.vue')
const Summary = () => import('@/views/SummaryPage.vue')
const Payment = () => import('@/views/PaymentPage.vue')
const PaymentSuccess = () => import('@/views/PaymentSuccess.vue')
const Ticket = () => import('@/views/Ticket.vue')
const Profile = () => import('@/views/Profile.vue')

const SelectCinema = () => import('@/views/admin/SelectCinema.vue')
const AdminLayout = () => import('@/layouts/AdminLayout.vue')
const AdminDashboard = () => import('@/views/admin/AdminDashboard.vue')
const AdminMovies = () => import('@/views/admin/AdminMovies.vue')
const AdminHalls = () => import('@/views/admin/AdminHalls.vue')
const AdminShowtimes = () => import('@/views/admin/AdminShowtimes.vue')
const AdminTickets = () => import('@/views/admin/AdminTickets.vue')

const routes = [
  {
    path: '/',
    redirect: () => {
      const token = localStorage.getItem('token')

      return token ? '/home' : '/login'
    }
  },
  {
    path: '/login',
    name: 'Login',
    component: Login
  },
  {
    path: '/home',
    name: 'Home',
    component: Home
  },
  {
    path: '/movie/:movieId',
    name: 'Movie',
    component: Movie
  },
  // {
  //   path: '/showtimes',
  //   name: 'Showtimes',
  //   component: Showtimes
  // },
  {
    path: '/showtimes/:id',
    name: 'Showtimes',
    component: Showtimes
  },
  // {
  //   path: '/seats',
  //   name: 'Seats',
  //   component: Seats
  // },
   {
    path: '/seats/:showtimeId',
    name: 'Seats',
    component: Seats
  },
  {
    path: '/showtimes/:showtimeId/summary',
    name: 'Summary',
    component: Summary
  },
  {
    path: '/payment/:showtimeId',
    name: 'Payment',
    component: Payment
  },
  {
    path: '/payment-success',
    name: 'PaymentSuccess',
    component: PaymentSuccess
  },
  {
    path: '/ticket',
    name: 'Ticket',
    component: Ticket
  },
  {
    path: '/profile',
    name: 'Profile',
    component: Profile
  },
  {
    path: '/admin/select-cinema',
    name: 'SelectCinema',
    component: SelectCinema
  },
  {
    path: '/admin',
    component: AdminLayout,

    children: [
      {
        path: 'dashboard',
        name: 'AdminDashboard',
        component: AdminDashboard
      },

      {
        path: 'movies',
        name: 'AdminMovies',
        component: AdminMovies
      },
      {
        path: 'halls',
        name: 'AdminHalls',
        component: AdminHalls
      },

      {
        path: 'showtimes',
        name: 'AdminShowtimes',
        component: AdminShowtimes
      },
      {
        path: 'tickets',
        name: 'AdminTickets',
        component: AdminTickets
      }
    ]
  }
//   {
//     path: '/movies',
//     name: 'Movies',
//     component: Movies
//   },
//   {
//     path: '/movies/:id',
//     name: 'MovieDetail',
//     component: MovieDetail,
//     props: true
//   },
//   {
//     path: '/seat-selection/:showtimeId',
//     name: 'SeatSelection',
//     component: SeatSelection,
//     props: true
//   },
//   {
//     path: '/checkout',
//     name: 'Checkout',
//     component: Checkout
//   },
//   {
//     path: '/login',
//     name: 'Login',
//     component: Login
//   }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// ROUTE GUARD
router.beforeEach((to, from, next) => {

  const token = localStorage.getItem('token')

  const user = JSON.parse(
    localStorage.getItem('user')
  )

  // public routes
  const publicRoutes = ['/login']

  // check if route is public
  const isPublic = publicRoutes.includes(to.path)

  // not logged in
  if (!token && !isPublic) {
    return next('/login')
  }

  // admin routes
  if (to.path.startsWith('/admin')) {

    // only admin/staff allowed
    if (
      !user ||
      (
        user.role !== 'admin' &&
        user.role !== 'staff'
      )
    ) {
      return next('/home')
    }
  }

  // customer trying to access login again
  if (to.path === '/login' && token) {

    if (
      user.role === 'admin' ||
      user.role === 'staff'
    ) {
      return next('/admin/select-cinema')
    }

    return next('/home')
  }

  next()
})

export default router
