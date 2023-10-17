<template>
  <div class="filter-list border">
    <div class="filter-list__content">
      <div class="filter-list__hide">
        <input type="checkbox">
        <p>Скрыть пройденные</p>
      </div>
      <MySelect
          :title="selectTitle"
          :v-model="selectedItem"
          :options="profileOptions"
      />
    </div>
    <MyButton
      class="filter-list__button"
    >
      Применить
    </MyButton>
  </div>
</template>

<script>

export default {
  data() {
    return {
      selectTitle: 'Выбрать категорию',
      selectedItem: '',
      profileOptions: [
        {name: 'Категория'},
      ],
    }
  },
}
</script>

<style lang="scss">
  .filter-list {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    align-items: center;
    gap: 25px;
    padding: 20px;

    &__content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
    }

    &__hide {
      display: flex;
      gap: 10px;
    }
  }

  @media screen and (max-width: 768px) {
    .filter-list {
      gap: 20px;
      flex-direction: row;

      &__content {
        flex-direction: row;
      }

      &__button {
        margin-top: 0;
      }
    }
  }

  @media screen and (max-width: 570px) {
    .filter-list {
      gap: 15px;
      padding: 15px;

      &__content {
        flex-direction: column;
        gap: 15px;
      }
    }
  }

  @media screen and (max-width: 500px) {
    .filter-list {
      &__hide {
        font-size: 15px;
      }
    }
  }

  @media screen and (max-width: 375px) {
    .filter-list {
      &__hide {
        font-size: 14px;
      }
    }
  }
</style>