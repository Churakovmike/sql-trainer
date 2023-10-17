<template>
  <button
    class="task-item"
  >
    <p class="task-item__title">{{ category.title }}</p>
    <div class="task-item__right">
      <p class="task-item__count">{{ category.count }}</p>
      <MyButton
        class="task-item__button"
        @click="$router.push(`/task/${category.id}`)"
      >
        <img src="../assets/image/arrow.svg" alt="arrow">
      </MyButton>
    </div>
  </button>
</template>

<script>
import MyButton from "@/components/UI/MyButton.vue";

export default {
  name: 'TaskItem',
  components: {MyButton},
  props: {
    category: {
      type: Object,
      require: true,
    }
  }
}
</script>

<style lang="scss">
  .task-item {
    font-size: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 12px;
    border: 1px solid #000000;
    border-radius: 5px;
    transition: all 0.3s ease;

    &__right {
      display: flex;
      gap: 10px;
    }

    &__count {
      background-color: #4CAD59;
      padding: 7px;
      border-radius: 15px 10px;
      color: #ffffff;
      transition: all 0.3s ease;
    }

    &__button {
      width: 35px;
      height: 35px;
      background-color: #367A3F;
      transition: all 0.3s ease;

      &:hover {
        transform: scale(1.05);
        transition: all 0.3s ease;
      }
    }

    &__button img {
      width: 100%;
    }
  }

  @media screen and (max-width: 570px) {
    .task-item {
      font-size: 16px;
      padding: 10px;
    }
  }
</style>