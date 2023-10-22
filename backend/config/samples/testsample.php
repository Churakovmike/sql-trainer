<?php

return [
<<< EOT
create table clients
(
    id      integer      not null
        constraint clients_pk
            primary key autoincrement,
    name    varchar(128) not null,
    address varchar(128) not null,
    age     integer      not null
);

create table products
(
    id    integer      not null
        constraint products_pk
            primary key autoincrement,
    name  varchar(128) not null,
    price integer      not null
);

create table client_products
(
    id         integer           not null
        constraint client_products_pk
            primary key autoincrement,
    client_id  integer           not null
        constraint client_products_clients_id_fk
            references clients,
    product_id integer           not null
        constraint client_products_products_id_fk
            references products,
    count      integer default 0 not null
);


EOT
];
