<template>
  <div class="task-page page-column">
    <HeaderSection/>
    <div class="task-page__wrapper content">
      <BreadCrumbs>
        Главная/Задания/Список заданий/Создание таблиц/Задание
      </BreadCrumbs>
      <div class="task-page__content">
        <div class="task-page__task">
          <DoTask
            class="task-page__do-task"
          />
          <MyButton
            @click="showResults"
          >
            Проверить
          </MyButton>
          <div
            class="task-page__results"
            v-if="showResultsFlag"
          >
            <TableResults/>
            <TableResults/>
          </div>
        </div>
        <div class="task-page__info">
          <h3 class="task-page__info-title">Материалы</h3>
          <div class="task-page__info-text">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit,
            sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
            nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
            reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia.
          </div>
          <MyButton
            class="task-page__download"
            @click="showModal"
          >
            Скачать SQL-код
          </MyButton>
        </div>
        <ModalWindow
            v-model:show="modalVisible"
            class="task-page__modal"
        >
          <MyTextarea class="task-page__modal-area"/>
          <div class="task-page__modal-buttons">
            <MyButton>Скопировать</MyButton>
            <MyButton
                @click="hideModal"
            >
              Закрыть
            </MyButton>
          </div>
        </ModalWindow>
      </div>
    </div>
    <FooterSection/>
  </div>
</template>

<script>
import HeaderSection from "@/components/HeaderSection.vue";
import FooterSection from "@/components/FooterSection.vue";
import DoTask from "@/components/DoTask.vue";
import MyButton from "@/components/UI/MyButton.vue";
import TableResults from "@/components/UI/TableResult.vue";
import ModalWindow from "@/components/UI/ModalWindow.vue";

export default {
  name: 'TaskPage',
  components: {
    ModalWindow,
    TableResults,
    MyButton,
    DoTask,
    FooterSection,
    HeaderSection
  },
  data() {
    return {
      showResultsFlag: false,
      modalVisible: false,
    }
  },
  methods: {
    showResults () {
      this.showResultsFlag = true;
    },
    showModal() {
      this.modalVisible = true;
    },
    hideModal() {
      this.$emit('update:show', false)
    }
  }
}
</script>

<style lang="scss">
  .task-page {
    &__wrapper {
      gap: 20px;
      flex-direction: column;
    }

    &__content {
      display: flex;
      align-items: stretch;
      justify-content: space-evenly;
      gap: 30px;
    }

    &__task {
      display: flex;
      flex-direction: column;
      width: 100%;
      gap: 30px;
    }

    &__results {
      display: flex;
      justify-content: space-between;
      gap: 30px;
    }

    &__info {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-self: flex-start;
      gap: 15px;
      padding: 15px;
      max-width: 400px;
      height: 100%;
      border: 1px solid #367A3F;
      border-radius: 5px;

      &-title {
        font-size: 18px;
        font-weight: 500;
      }

      &-text {
        line-height: 150%;
      }
    }

    &__download {
      align-self: flex-start;
    }

    &__modal {
      &-area {
        margin-bottom: 20px;
      }

      &-buttons {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 0 40px;
      }
    }
  }

  @media screen and (max-width: 960px) {
    .task-page {
      &__content {
        gap: 20px;
        flex-direction: column;
      }

      &__task {
        gap: 20px;
      }

      &__info {
        max-width: 100%;
      }
    }
  }

  @media screen and (max-width: 560px) {
    .task-page {
      &__results {
        gap: 20px;
      }
    }
  }

  @media screen and (max-width: 500px) {
    .task-page {
      &__info {
        gap: 10px;

        &-text {
          font-size: 15px;
        }
      }
    }
  }

  @media screen and (max-width: 530px) {
    .task-page {
      &__modal {
        &-buttons {
          padding: 0 30px;
          gap: 15px;
        }
      }
    }
  }

  @media screen and (max-width: 430px) {
    .task-page {
      &__modal {
        &-buttons {
          padding: 0 20px;
        }
      }
    }
  }

  @media screen and (max-width: 375px) {
    .task-page {
      &__modal {
        &-buttons {
          padding: 0 10px;
        }
      }
    }
  }

  @media screen and (max-width: 410px) {
    .task-page {
      &__results {
        gap: 10px;
      }
    }
  }

  @media screen and (max-width: 375px) {
    .task-page {
      &__content {
        gap: 15px;
      }

      &__task {
        gap: 15px;
      }

      &__info {
        &-title {
          font-size: 16px;
        }

        &-text {
          font-size: 14px;
        }
      }
    }
  }
</style>