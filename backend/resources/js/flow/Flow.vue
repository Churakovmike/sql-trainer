<script setup>
import { Background } from '@vue-flow/background'
import { Panel, VueFlow, isNode, Position, MarkerType } from '@vue-flow/core'
import {Controls} from '@vue-flow/controls'
import TableNode from "./TableNode.vue";
import { ref } from 'vue'
import {columnIndexTypes, columnDataTypes} from "./presets.js";

let usersTableData = {
    tableName: "users",
    tableDescription: "Список пользователей",
    columns: [
        {
            columnName: "id",
            columnDescription: "Первичный ключ",
            columnType: "INT",
            indexType: columnIndexTypes.primary
        },
        {
            columnName: "email",
            columnDescription: "Email пользователя",
            columnType: "VARCHAR",
            indexType: null
        },
        {
            columnName: "name",
            columnDescription: "Имя пользователя",
            columnType: "VARCHAR",
            indexType: null
        },
        {
            columnName: "status_id",
            columnDescription: "Статус пользователя",
            columnType: "INT",
            indexType: columnIndexTypes.secondary
        }
    ],
    edges: [
        { id: "top", position: Position.Top, type: "target" },
        { id: "bottom", position: Position.Bottom, type: "source" },
        { id: "right", position: Position.Right, type: "source" },
        { id: "left", position: {x:500,y:200}, type: "source" }
    ],
}
let productsTableData = {
    tableName: "products",
    tableDescription: "Список товаров",
    columns: [
        {
            columnName: "id",
            columnDescription: "Первичный ключ",
            columnType: "INT",
            indexType: columnIndexTypes.primary
        },
        {
            columnName: "name",
            columnDescription: "Название товара",
            columnType: "VARCHAR",
            indexType: null
        },
        {
            columnName: "price",
            columnDescription: "Цена товара",
            columnType: "INT",
            indexType: null
        },
    ],
}
let usersProductsTableData = {
    tableName: "users_products",
    tableDescription: "Список товаров",
    columns: [
        {
            columnName: "id",
            columnDescription: "Первичный ключ",
            columnType: columnDataTypes.int,
            indexType: columnIndexTypes.primary
        },
        {
            columnName: "user_id",
            columnDescription: "Идентификатор пользователя",
            columnType: columnDataTypes.int,
            indexType: columnIndexTypes.secondary
        },
        {
            columnName: "product_id",
            columnDescription: "Идентификатор товара",
            columnType: columnDataTypes.int,
            indexType: columnIndexTypes.secondary
        },
        {
            columnName: "created_at",
            columnDescription: "Дата покупки в ts",
            columnType: columnDataTypes.int,
            indexType: null
        },
    ],
}
let userInfoTableData = {
    tableName: "user_info",
    tableDescription: "Информация о пользователе",
    columns: [
        {
            columnName: "id",
            columnDescription: "Первичный ключ",
            columnType: "INT",
            indexType: columnIndexTypes.primary
        },
        {
            columnName: "user_id",
            columnDescription: "Идентификатор пользователя",
            columnType: columnDataTypes.int,
            indexType: columnIndexTypes.secondary,
        },
        {
            columnName: "address",
            columnDescription: "Адрес пользователя",
            columnType: columnDataTypes.varchar,
            indexType: null
        },
    ],
}

const elements = ref([
    // таблицы
    {id: '1', type: 'custom', label: 'node 1', position: {x: 100, y: 0}, class: 'light', data: usersTableData, sourcePosition: Position.Right},
    {id: '2', type: 'custom', label: 'node 2', position: {x: 450, y: 0}, class: 'light', data: productsTableData, targetPosition: Position.Left},
    // {id: '1001', label: '2' ,position: {x: 0, y: 45}, parentNode: '1', style: { opacity: 0.5, width: '250px', height: '30px' }, connectable: true, sourcePosition: Position.Left},
    // {id: '1002', label: '2' ,position: {x: 350, y: 45}, parentNode: '1', style: { opacity: 0.5, width: '250px', height: '30px' }, connectable: true, targetPosition: Position.Left},
    // {id: '1', type: 'input',label: html, position: {x: 250, y: 0}, class: 'light', data: productsTableData, sourcePosition: Position.Left},
    // {id: '2', type: 'input',label: html, position: {x: 450, y: 0}, class: 'light', data: productsTableData, targetPosition: Position.Left},
    // {id: '3', type: 'custom', position: {x: 100, y: 200}, class: 'light', data: usersProductsTableData},
    // {id: '4', type: 'custom', position: {x: 450, y: 200}, class: 'light', data: userInfoTableData},
    {id: '3', type: 'input', label: 'test 3 node', position: {x: 0, y:-50}, sourcePosition: Position.Right},
    {id: '4', type: 'input', label: 'test 4 node', position: {x: 0, y:-100}, sourcePosition: Position.Right},
    //соединяющие ребра/стрелки/грани/edges
    {id: 'e1-2', source: '1', target: '2', markerEnd: MarkerType.Arrow, type: 'step'},
    // {id: 'e3-4', source: '3', target: '4'},
    // {id: 'custom1', source: '1001', target: '1002', type: 'step'},
])

</script>
<template>
    <VueFlow v-model="elements" fit-view-on-init>
        <Background variant="dots" bg-color="#cde3b8"/>

        <template #node-custom="customNodeProps">
            <TableNode v-bind="customNodeProps" />
        </template>

<!--        <template #node-special="specialNodeProps">-->
<!--            <TableNode v-bind="specialNodeProps" />-->
<!--        </template>-->

        <Controls/>
    </VueFlow>
</template>
