<template>
  <div class="task-list border">
    <TaskItem
      v-for="category in categories"
      :key="category.key"
      :category="category"
    />
  </div>
</template>

<script>
import TaskItem from "@/components/TaskItem.vue";

export default {
  components: {
    TaskItem
  },
  props: {
    categories: {
      type: Array,
      require: true,
    }
  }
}
</script>

<style lang="scss">
  .task-list {
    display: flex;
    flex-direction: column;
    padding: 20px;
    gap: 15px;
  }

  @media screen and (max-width: 570px) {
    .task-list {
      padding: 15px;
    }
  }
</style>