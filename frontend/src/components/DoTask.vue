<template>
  <div class="do-task">
    <h2 class="do-task__title">Название задания</h2>
    <p class="do-task__text">
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
      Описание задания
    </p>
    <MyTextarea/>
  </div>
</template>

<script>

export default {
  name: 'DoTask',
}
</script>

<style lang="scss">
  .do-task {
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;

    &__title {
      font-size: 18px;
      font-weight: 500;
      align-self: flex-start;
    }

    &__text {
      line-height: 150%;
      align-self: flex-start;
    }
  }
  
  @media screen and (max-width: 1024px) {
    .do-task {
      gap: 15px;
    }
  }
  
  @media screen and (max-width: 500px) {
    .do-task {
      gap: 10px;

      &__text {
        font-size: 15px;
      }
    }
  }
  
  @media screen and (max-width: 375px) {
    .do-task {
      &__title {
        font-size: 16px;
      }

      &__text {
        font-size: 14px;
      }
    }
  }
</style>