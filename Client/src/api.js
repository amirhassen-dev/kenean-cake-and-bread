import axios from 'axios';

const api = axios.create({
  baseURL: '/api',
  timeout: 15000,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && error.response.status === 401) {
      const publicPaths = [
        '/login',
        '/forgot-password',
        '/register',
        '/verify-email',
        '/',
        '/home',
        '/shop',
        '/branches',
        '/custom-cake',
        '/faq',
        '/contact',
        '/track-order',
        '/about',
      ];
      const currentPath = window.location.pathname;
      const isPublic = publicPaths.some((p) => currentPath === p || currentPath.startsWith('/product/'));
      const isInactivityExpired = error.response?.data?.code === 'SESSION_EXPIRED_INACTIVITY';

      if ((isInactivityExpired || !isPublic) && localStorage.getItem('token')) {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        localStorage.removeItem('actual_user');
        localStorage.removeItem('kenean_last_activity');

        if (currentPath !== '/login') {
          window.location.href = '/login?expired=inactivity';
        }
      }
    }
    return Promise.reject(error);
  }
);

export default api;
