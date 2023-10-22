<?php

namespace App\Services\Tasks;

enum TaskComplexity: int
{
    // уровень простых выборок без агрегирующий операций, только select () where ()/count
    case NOVICE = 0;
    // уровень выборок с агрегирующими функциями, без сложных джойнов и подзапросов
    case MEDIUM = 1;
    // уровень сложных выборок с агрегатами, union, join, подзапросами, перекрестными запросами
    case HARD = 2;
    // самые сложные заданию сюда
    case EXTRA_HARD = 3;

    // уровень заданий не поддающихся классификации по шкале [вырезано] и тем самым вызывающих [вырезано]
    case ULTRA_VIOLENCE_AND_YOU_WILL_CRY = 4;
    case NIGHTMARE = 5;
}
