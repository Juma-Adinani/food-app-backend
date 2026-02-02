CREATE DATABASE food_ordering_db;

USE food_ordering_db;

CREATE TABLE role(
    id int not null auto_increment primary key,
    role varchar(30) not null unique
);

insert into
    role (role)
values
    ('system admin'),
    ('owner'),
    ('customer');

CREATE TABLE system_user(
    id int not null auto_increment primary key,
    first_name varchar(40) not null,
    middle_name varchar(40) null,
    last_name varchar(40) not null,
    email varchar(40) null unique,
    phone varchar(40) not null,
    password varchar(400) not null,
    role_id int not null,
    foreign key (role_id) references role (id) on update cascade
);

insert into
    system_user
values
    (
        1,
        'Beatrice',
        '',
        'Samson',
        'admin@foodordering.com',
        '0789604093',
        sha1('admin123'),
        1
    );

CREATE TABLE customer(
    id int not null auto_increment primary key,
    system_user_id int not null,
    location varchar(50) not null,
    foreign key (system_user_id) references system_user(id) on update cascade
);

CREATE TABLE restaurant(
    id int not null auto_increment primary key,
    name varchar(60) not null,
    location varchar(60) not null,
    address varchar(50) null
);

CREATE TABLE restaurant_worker(
    id int not null auto_increment primary key,
    system_user_id int not null,
    restaurant_id int not null,
    foreign key (restaurant_id) references restaurant (id) on update cascade,
    foreign key (system_user_id) references system_user (id) on update cascade
);

CREATE TABLE category(
    id int not null auto_increment primary key,
    name varchar(30) not null unique
);

insert into
    category(name)
values
    ('food'),
    ('drinks');

CREATE TABLE food(
    id int not null auto_increment primary key,
    name varchar(50) not null,
    image longblob not null,
    price decimal(10, 2) not null,
    restaurant_worker_id int not null,
    is_available boolean default 1,
    category_id int not null,
    foreign key (category_id) references category (id) on update cascade,
    foreign key (restaurant_worker_id) references restaurant_worker (id) on update cascade
);

CREATE TABLE cart(
    id int not null auto_increment primary key,
    food_id int not null,
    quantity int not null,
    customer_id int not null,
    foreign key (customer_id) references customer (id) on update cascade,
    foreign key (food_id) references food (id) on update cascade
);

CREATE TABLE orders(
    id int not null auto_increment primary key,
    order_id varchar(40) not null unique,
    food_id int not null,
    quantity int not null,
    foreign key(food_id) references food (id) on update cascade
);

CREATE TABLE customer_order(
    id int not null auto_increment primary key,
    order_id varchar(40) not null unique,
    ordered_price decimal(10, 0) not null,
    payment_status enum('paid', 'pending') default 'pending',
    customer_id int not null,
    foreign key (customer_id) references customer (id) on update cascade
);

CREATE TABLE payment(
    id int not null auto_increment primary key,
    amount_paid decimal(10, 2) not null,
    order_id varchar(40) not null unique,
    customer_order_id int not null,
    foreign key (customer_order_id) references customer_order (id) on update cascade
);