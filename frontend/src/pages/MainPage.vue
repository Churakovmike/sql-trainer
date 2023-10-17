<template>
  <div class="main-page page-column">
    <HeaderSection/>
    <div class="main-page__content content">
      <div class="main-page__info">
        <h1 class="main-page__title">SQLTrainer</h1>
        <p class="main-page__text">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit,
          sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
          Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
          nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
          reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
          Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia.
        </p>
      </div>
      <div class="main-page__do-task">
        <DoTask/>
        <MyButton>
          Проверить
        </MyButton>
      </div>
    </div>
    <FooterSection/>
  </div>
</template>

<script>
import HeaderSection from "@/components/HeaderSection.vue";
import FooterSection from "@/components/FooterSection.vue";
import DoTask from "@/components/DoTask.vue";

export default {
  name: 'MainPage',
  components: {
    DoTask,
    FooterSection,
    HeaderSection
  }
}
</script>

<style lang="scss">
  .main-page {
    &__content {
      justify-content: space-between;
      gap: 40px;
    }

    &__info {
      min-width: 40%;
    }

    &__title {
      font-weight: 600;
      font-size: 38px;
      margin-bottom: 20px;
    }

    &__text {
      line-height: 150%;
      max-width: 550px;
    }

    &__do-task {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      gap: 20px;
    }
  }
  
  @media screen and (max-width: 1024px) {
    .main-page {
      &__title {
        font-size: 34px;
        margin-bottom: 15px;
      }
    }
  }
  
  @media screen and (max-width: 768px) {
    .main-page {
      &__content {
        flex-direction: column;
        gap: 30px;
      }
      
      &__text {
        max-width: 100%;
      }
    }
  }
  
  @media screen and (max-width: 640px) {
    .main-page {
      &__content {
        gap: 20px;
      }
      
      &__title {
        font-size: 30px;
        margin-bottom: 10px;
      }
    }
  }
  
  @media screen and (max-width: 500px) {
    .main-page {
      &__title {
        font-size: 28px;
      }

      &__text {
        font-size: 15px;
      }
    }
  }
  
  @media screen and (max-width: 375px) {
    .main-page {
      &__title {
        font-size: 26px;
      }

      &__text {
        font-size: 14px;
      }
    }
  }
  
  @media screen and (max-width: 320px) {
    .main-page {
      &__title {
        font-size: 25px;
      }
    }
  }
</style>