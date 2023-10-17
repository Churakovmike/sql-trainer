<template>
  <div class="task-list-page page-column">
    <HeaderSection/>
    <div class="task-list-page__content content">
      <BreadCrumbs
        class="task-list-page__crumbs"
      >
        Главная/Задания/Список заданий/Создание таблиц
      </BreadCrumbs>
      <div class="task-list-page__tasks">

        <div class="task-list-page__table">
          <TaskList
            :categories="categoriesArray"
          />
        </div>
        <FilterList/>
      </div>
      <MyPagination/>
    </div>
    <FooterSection/>
  </div>
</template>

<script>
import HeaderSection from "@/components/HeaderSection.vue";
import TaskList from "@/components/TaskList.vue";
import FilterList from "@/components/FilterList.vue";
import FooterSection from "@/components/FooterSection.vue";

export default {
  components: {
    FooterSection,
    FilterList,
    TaskList,
    HeaderSection,
  },
  data() {
    return {
      categoriesArray: [
        {id: 1, title: 'Создать таблицу продуктов', count: '14'},
        {id: 2, title: 'Обновить таблицу продуктов', count: '2'},
        {id: 3, title: 'Создать таблицу продуктов', count: '14'},
        {id: 4, title: 'Обновить таблицу продуктов', count: '2'},
        {id: 1, title: 'Создать таблицу продуктов', count: '14'},
        {id: 2, title: 'Обновить таблицу продуктов', count: '2'},
        {id: 3, title: 'Создать таблицу продуктов', count: '14'},
        {id: 4, title: 'Обновить таблицу продуктов', count: '2'},
      ],
    }
  }
}
</script>

<style lang="scss">
  .task-list-page {
    &__content {
      flex-direction: column;
      justify-content: space-evenly;
      align-items: center;
      gap: 30px;
    }

    &__tasks {
      display: flex;
      justify-content: space-between;
      width: 100%;
      gap: 30px;
    }

    &__table {
      width: 70%;
      display: flex;
      flex-direction: column;
    }
  }

  @media screen and (max-width: 768px) {
    .task-list-page {
      &__content {
        gap: 25px;
      }

      &__crumbs {
        margin-left: 0;
      }

      &__tasks {
        flex-direction: column-reverse;
        align-items: stretch;
        gap: 20px;
      }

      &__table {
        width: 100%;
      }
    }
  }

  @media screen and (max-width: 425px) {
    .task-list-page {
      &__content {
        gap: 20px;
      }
    }
  }
</style>