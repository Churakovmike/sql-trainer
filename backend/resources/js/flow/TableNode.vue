<script setup>
import { Position, Handle } from '@vue-flow/core'
import TooltipIcon from "./TooltipIcon.vue";
import PrimaryKeyIcon from "./PrimaryKeyIcon.vue";
import SecondaryKeyIcon from "./SecondaryKeyIcon.vue";
import {columnIndexTypes} from "./presets.js";

const props = defineProps(['label', 'tableData', 'data'])
</script>

<template>
    <div class="table-node">
        <div class="table-definition-container">
            <div class="table-title">
                <span class="table-title-name">{{ props.data.tableName }} {{props.label}}</span>
                <span class="table-tooltip"><TooltipIcon />
                    <span class="table-tooltip-text">{{ props.data.tableDescription }}</span>
                </span>
            </div>
            <div class="table-columns" v-for="column in props.data.columns">
                <Handle
                    v-for="edge in props.data.edges"
                    :type="edge.type"
                    :position="edge.position"
                    :id="edge.id"
                    :connectable-end="false"
                    :connectable-start="false"
                />
                <div class="table-column-icon" v-if="column.indexType === columnIndexTypes.primary"><PrimaryKeyIcon /></div>
                <div class="table-column-icon" v-else-if="column.indexType === columnIndexTypes.secondary"><SecondaryKeyIcon /></div>
                <div class="table-column-icon" v-else></div>
                <div class="table-column-description">
                    <div class="table-column-name">{{ column.columnName }}</div>
                    <div class="table-column-type">{{ column.columnType }}</div>
                </div>
                <div class="table-column-tooltip">
                    <span class="column-tooltip"><TooltipIcon />
                        <span class="column-tooltip-text">{{ column.columnDescription }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
.table-node {
    width: 250px;
}
.table-definition-container {
    border-top: 6px solid #92a4e9;
    border-radius: 8px;
    height: 100%;
    width: 100%;
    background-color: white;
}
.table-title {
    display: flex;
    border-bottom: 1px solid #cbd5e1;
    text-align: center;
    align-items: center;
    justify-content: center;
    font-size: 0.8em;
    padding: 8px 0;
}
.table-title-name::after {
    content: "\00a0";
}
.table-columns {
    display: flex;
    justify-content: space-between;
    padding: 6px 8px;
    line-height: 1.2;
}
.table-column-description {
    flex-grow: 1;
    overflow: hidden;
    display: flex;
    justify-content: space-between;

}
.table-column-icon {
    width: 10px;
    display: flex;
    padding: 3px;
}
.table-column-name {
    display: flex;
    font-size: 14px;
}
.table-column-type {
    display: flex;
    font-size: 14px;
    color: rgba(51,51,51,.4);
    box-shadow: -10px 0 6px 0 white;
}
.table-column-tooltip {
    width: 14px;
    display: flex;
    text-align: center;
    margin-left: 2px;
}
.table-tooltip {
    position: relative;
    display: flex;
    /*border: 1px dotted black;*/
    /*border-radius: 50px;*/
    font-size: 14px;
    padding-top: 4px;
}
.table-tooltip .table-tooltip-text {
    visibility: hidden;
    width: 120px;
    background-color: black;
    color: #fff;
    text-align: center;
    padding: 5px 0;
    border-radius: 6px;

    bottom: 100%;
    left: 50%;
    margin-left: -60px;

    position: absolute;
    z-index: 1;
}
.table-tooltip:hover .table-tooltip-text {
    visibility: visible;
}
.column-tooltip {
    position: relative;
    display: flex;
    font-size: 14px;
    /*padding-top: 4px;*/
}
.column-tooltip .column-tooltip-text {
    visibility: hidden;
    width: 120px;
    background-color: black;
    color: #fff;
    text-align: center;
    padding: 5px 0;
    border-radius: 6px;

    bottom: 100%;
    left: 50%;
    margin-left: -60px;

    position: absolute;
    z-index: 1;
}
.column-tooltip:hover .column-tooltip-text {
    visibility: visible;
}
</style>
