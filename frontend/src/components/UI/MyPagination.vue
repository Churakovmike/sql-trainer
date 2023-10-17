<template>
  <table class="pagination">
    <td class="pagination__item">Previous</td>
    <td
      v-for="number in numbers"
      :key="number"
      class="pagination__item"
    >
      {{ number }}
    </td>
    <td class="pagination__item">Next</td>
  </table>
</template>

<script>
export default {
  name: 'MyPagination',
  computed: {
    numbers() {
      return this.generateNumbers(1, 100).slice(0, 3);
    }
  },
  methods: {
    generateNumbers(start, end) {
      const result = []
      for (let i = start; i <= end; i++) {
        result.push(i)
      }
      return result;
    }
  }
}
</script>

<style lang="scss">
  .pagination {
    max-width: 250px;
    text-align: center;
    border: 1px solid #000000;
    border-collapse: collapse;

    &__item {
      padding: 10px;
      border: 1px solid #000000;
      cursor: pointer;
      transition: all 0.3s ease;

      &:hover {
        color:#ffffff;
        background-color: #367A3F;
        transition: all 0.3s ease;
      }
    }
  }

  @media screen and (max-width: 500px) {
    .pagination {
      &__item {
        font-size: 15px;
      }
    }
  }

  @media screen and (max-width: 375px) {
    .filter-list {
      &__item {
        font-size: 14px;
      }
    }
  }
</style>