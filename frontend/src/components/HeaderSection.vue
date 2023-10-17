<template>
  <section class="header">
    <MyLogo
      @click="$router.push('/')"
    />
    <div
      class="navigation"
      :class="{ 'navigation--open': isMenuOpen }"
    >
      <div class="navigation__content">
        <NavSection
            class="navigation__list"
            v-show="isMenuOpen"
            :items="mainItems"
            :isMenuOpen="isMenuOpen"
        />
        <NavSection
          class="navigation__list"
          :items="navItems"
          :isMenuOpen="isMenuOpen"
        />
        <NavSection
          class="navigation__list"
          v-show="isMenuOpen"
          :items="profileItems"
          :isMenuOpen="isMenuOpen"
        />
        <NavSection
          class="navigation__list navigation__profile"
          v-show="!isMenuOpen"
          :items="profileItems"
          :isMenuOpen="isMenuOpen"
        />
      </div>
    </div>
    <IconBurger
      :isMenuOpen="isMenuOpen"
      @click="toggleMenu"
    />
  </section>
</template>

<script>
import NavSection from "@/components/NavSection.vue";
import IconBurger from "@/components/UI/IconBurger.vue";

export default {
  name: 'HeaderSection',
  components: {
    IconBurger,
    NavSection,
  },
  data() {
    return {
      selectTitle: 'Профиль',
      selectedItem: '',
      profileItems: [
        {value: 'profile-page', name: 'Аккаунт', route: '/profile'},
        {value: 'exit', name: 'Выход', route: '/exit'},
      ],
      navItems: [
        {name: 'Задания', route: '/task-list'},
      ],
      mainItems: [
        {name: 'Главная', route: '/'},
      ],
      isMenuOpen: false,
    }
  },
  methods: {
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen
    },
    closeMenu() {
      this.isMenuOpen = false;
    },
    handleResize() {
      if (window.innerWidth > 768) {
        this.closeMenu();
      }
    },
  },
  mounted() {
    window.addEventListener('resize', this.handleResize);
  },
}
</script>

<style lang="scss">
  .header {
    position: fixed;
    z-index: 100;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 10px 40px 10px 20px;
    background-color: #B9FAC2;
  }

  .navigation {
    width: 100%;
    &__content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 50px;
    }
    
    &__list {
      display: flex;
      gap: 20px;
    }

    &__profile {
      font-size: 18px;
    }
  }

  @media screen and (max-width: 768px) {
    .header {
      padding: 10px 35px 10px 15px;
    }
    
    .navigation {
      display: flex;
      align-items: flex-start;
      justify-content: center;
      position: fixed;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: #B9FAC2;
      overflow: auto;
      transition: all 0.5s ease 0s;
      left: 100%;

      &__content {
        flex-direction: column;
        gap: 20px;
        margin: 150px 30px 50px;
      }

      &__list {
        flex-direction: column;
      }

      &--open {
        left: 0;
      }
    }
  }
  
  @media screen and (max-width: 640px) {
    .header {
      padding: 5px 20px 5px 10px;
    }
  }

  @media screen and (max-width: 425px) {
    .header {
      padding: 20px;
      justify-content: flex-end;
    }
  }
</style>