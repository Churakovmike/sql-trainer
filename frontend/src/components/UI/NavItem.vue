<template>
  <li
    @click="navigateToPage"
    class="nav-item"
    :class="{ 'nav-item--open': isMenuOpen }"
  >
    <slot></slot>
  </li>
</template>

<script>
export default {
  name: 'NavItem',
  props: {
    route: {
      type: String,
      required: true,
    },
    isMenuOpen: {
      type: Boolean,
      default: false,
    }
  },
  methods: {
    navigateToPage() {
      this.$router.push(this.route);
    },
  },
}
</script>

<style lang="scss">
  .nav-item {
    width: 120px;
    text-align: center;
    background-color: #4CAD59;
    border-radius: 20px;
    padding: 12px;
    color: #ffffff;
    cursor: pointer;
    transition: all 0.3s ease;

    &:hover,
    &:active {
      background-color: #367A3F;
      transition: all 0.3s ease;
    }
    
    &--open {
      font-size: 20px;
      padding: 15px;
    }
  }

  @media screen and (max-width: 500px) {
    .nav-item {
      &--open{
        font-size: 18px;
      }
    }
  }

  @media screen and (max-width: 375px) {
    .nav-item {
      &--open{
        font-size: 16px;
      }
    }
  }
</style>