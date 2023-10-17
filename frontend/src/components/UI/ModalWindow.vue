<template>
  <div
      class="modal"
      v-if="show"
      @click="hideModal"
  >
    <div
      class="modal__content"
      @click.stop
    >
      <slot></slot>
    </div>
  </div>
</template>

<script>

export default {
  name: 'ModalWindow',
  props: {
    show: {
      type: Boolean,
      default: false,
    }
  },
  methods: {
    hideModal() {
      this.$emit('update:show', false)
    }
  }
}
</script>

<style lang="scss">
  .modal {
    top: 80px;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    position: fixed;
    display: flex;
    align-items: center;

    &__content {
      margin: 0 auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 5px;
      min-height: 200px;
      max-height: 500px;
      min-width: 600px;
      max-width: 800px;
    }
  }

  @media screen and (max-width: 630px) {
    .modal {
      &__content {
        min-width: 500px;
      }
    }
  }

  @media screen and (max-width: 530px) {
    .modal {
      &__content {
        min-width: 400px;
      }
    }
  }

  @media screen and (max-width: 430px) {
    .modal {
      top: 60px;
      &__content {
        min-width: 300px;
      }
    }
  }

  @media screen and (max-width: 375px) {
    .modal {
      &__content {
        min-width: 200px;
      }
    }
  }
</style>