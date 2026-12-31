import { defineStore } from 'pinia';
import api from '../api';
import { useCartStore } from './cart';

let activeBranchesRequest = null;

export const useBranchStore = defineStore('branch', {
  state: () => {
    const rawSaved = localStorage.getItem('selectedBranchId');
    const saved = (rawSaved && rawSaved !== 'all' && !isNaN(Number(rawSaved))) ? parseInt(rawSaved) : null;
    return {
      branches: [],
      selectedBranchId: saved, // null represents "All Branches"
      loading: false,
      isPickerModalOpen: false,
    };
  },

  getters: {
    selectedBranch: (state) => {
      if (!state.selectedBranchId || state.selectedBranchId === 'all') return null;
      if (!Array.isArray(state.branches) || state.branches.length === 0) return null;
      return state.branches.find((b) => b.branch_id === Number(state.selectedBranchId)) || null;
    },
    isAllBranches: (state) => {
      return !state.selectedBranchId || state.selectedBranchId === 'all';
    },
    currentBranchName: (state) => {
      if (!state.selectedBranchId || state.selectedBranchId === 'all') {
        return 'All Branches';
      }
      const b = state.branches.find((br) => br.branch_id === Number(state.selectedBranchId));
      return b?.branch_name || 'All Branches';
    },
    isCurrentBranchShoppingEnabled: (state) => {
      if (!state.selectedBranchId || state.selectedBranchId === 'all') return true;
      const b = state.branches.find((br) => br.branch_id === Number(state.selectedBranchId));
      if (!b) return true;
      return b.is_shopping_enabled !== false && b.status === 'Active';
    },
    isBranchShoppingEnabled: (state) => (branchId) => {
      if (!branchId || branchId === 'all') return true;
      const b = state.branches.find((br) => br.branch_id === Number(branchId));
      if (!b) return true;
      return b.is_shopping_enabled !== false && b.status === 'Active';
    },
  },

  actions: {
    async fetchBranches(force = false) {
      if (activeBranchesRequest && !force) {
        return activeBranchesRequest;
      }

      this.loading = true;
      const req = (async () => {
        try {
          const res = await api.get('/branches');
          this.branches = res.data || [];
          if (this.branches.length > 0 && this.selectedBranchId && this.selectedBranchId !== 'all') {
            const exists = this.branches.some((b) => b.branch_id === Number(this.selectedBranchId));
            if (!exists) {
              this.selectedBranchId = null;
              localStorage.setItem('selectedBranchId', 'all');
            }
          }
          return this.branches;
        } catch (err) {
          console.error('Failed to load branches', err);
          return this.branches;
        } finally {
          this.loading = false;
          if (activeBranchesRequest === req) {
            activeBranchesRequest = null;
          }
        }
      })();

      activeBranchesRequest = req;
      return req;
    },

    setSelectedBranch(branchId) {
      if (!branchId || branchId === 'all') {
        this.selectedBranchId = null;
        localStorage.setItem('selectedBranchId', 'all');
        localStorage.removeItem('cart_branch_id');

        const cartStore = useCartStore();
        cartStore.branchId = null;
        cartStore.save();
        return;
      }

      const numId = Number(branchId);
      this.selectedBranchId = numId;
      localStorage.setItem('selectedBranchId', String(numId));
      localStorage.setItem('cart_branch_id', String(numId));

      // Revalidate cart items and prices for the newly selected branch
      const cartStore = useCartStore();
      cartStore.branchId = numId;
      cartStore.save();
      cartStore.revalidateForBranch(numId);
    },

    openPicker() {
      this.isPickerModalOpen = true;
    },

    closePicker() {
      this.isPickerModalOpen = false;
    },

    togglePicker() {
      this.isPickerModalOpen = !this.isPickerModalOpen;
    },
  },
});
