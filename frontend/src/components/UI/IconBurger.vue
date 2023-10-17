<template>
  <button
      :class="{ 'icon--active': isMenuOpen }"
      class="icon"
      type="button"
      @click="toggleMenu"
  >
    <div class="icon__wrapper">
      <div class="icon__menu">
      </div>
    </div>
  </button>
</template>

<script>
export default {
  name: 'IconBurger',
  data() {
    return {
      isMenuOpen: false,
    }
  },
  methods: {
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen
    }
  }
}
</script>

<style lang="scss">
  .icon {
    display: none;
  
    &__wrapper {
      width: 30px;
      height: 22px;
      display: flex;
      justify-content: center;
      align-items: center;
      padding-top: 20px;
    }
  
    &__menu {
      position: relative;
      width: 30px;
      height: 2px;
      background-color: #367A3F;
      top: -10px;
    }
  
    &__menu::before {
      position: absolute;
      content: '';
      top: -10px;
      left: 0;
      width: 30px;
      height: 2px;
      background-color: #367A3F;
    }
  
    &__menu::after {
      position: absolute;
      content: '';
      top: 10px;
      left: 0;
      width: 30px;
      height: 2px;
      background-color: #367A3F;
    }
  }
  
  @media screen and (max-width: 768px) {
    .icon {
      display: block;
      background-color: transparent;
      transition: all 0.5s ease 0s;
  
      &--active {
        transform: rotate(90deg);
        transition: all 0.5s ease 0s;
      }
    }
  }
  
  @media screen and (max-width: 425px) {
    .icon {
      &__menu,
      &__menu::before,
      &__menu::after {
        width: 25px;
      }
      
      &__menu::before {
        top: -8px;
      }
      
      &__menu::after {
        top: 8px;
      }
    }
  }
</style>