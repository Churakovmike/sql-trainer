<template>
  <div class="table-results">
    <p>Результат</p>
    <div class="table-results__wrapper">
      <table class="table-results__table">
        <tr class="table-results__row" v-for="row in 20" :key="row">
          <td class="table-results__item" v-for="col in 20" :key="col"></td>
        </tr>
      </table>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TableResults',
}
</script>

<style lang="scss">
  .table-results {
    display: flex;
    flex-direction: column;
    gap: 15px;
    text-align: center;

    &__wrapper {
      max-width: 400px;
      max-height: 300px;
      overflow: scroll;
    }

    &__table {
      border-collapse: collapse;
    }

    &__item {
      text-align: center;
      padding: 5px;
      border: 1px solid #000000;
      min-width: 40px;
      height: 30px;
    }
  }

  @media screen and (max-width: 1200px) {
    .table-results {

      &__wrapper {
        max-width: 360px;
      }
    }
  }

  @media screen and (max-width: 1120px) {
    .table-results {

      &__wrapper {
        max-width: 320px;
      }
    }
  }

  @media screen and (max-width: 1040px) {
    .table-results {

      &__wrapper {
        max-width: 280px;
        max-height: 280px;
      }
    }
  }

  @media screen and (max-width: 960px) {
    .table-results {

      &__wrapper {
        max-width: 400px;
        max-height: 300px;
      }
    }
  }

  @media screen and (max-width: 860px) {
    .table-results {

      &__wrapper {
        max-width: 360px;
      }
    }
  }

  @media screen and (max-width: 830px) {
    .table-results {

      &__wrapper {
        max-width: 320px;
      }
    }
  }

  @media screen and (max-width: 750px) {
    .table-results {

      &__wrapper {
        max-width: 280px;
        max-height: 280px;
      }
    }
  }

  @media screen and (max-width: 680px) {
    .table-results {

      &__wrapper {
        max-width: 240px;
        max-height: 240px;
      }
    }
  }

  @media screen and (max-width: 560px) {
    .table-results {
      &__wrapper {
        max-width: 200px;
        max-height: 200px;
      }
    }
  }

  @media screen and (max-width: 480px) {
    .table-results {
      &__wrapper {
        max-width: 160px;
        max-height: 160px;
      }
    }
  }

  @media screen and (max-width: 360px) {
    .table-results {
      &__wrapper {
        max-width: 120px;
        max-height: 120px;
      }
    }
  }

</style>