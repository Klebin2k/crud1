abrir o cmd
cd / sair
cd xampp
cd mysql -u root -p -P 3307
copiar e colar o código a baixo

create database bdpiagetnoite;
use bdpiagetnoite;
create table tbcliente(
    codigo int primary key auto_increment,
    nome varchar(90),
    email varchar(110),
    idade int
);
show tables;
desc tbcliente;
select *from tbcliente;

create table tbproduto(
    codigo int primary key auto_increment,
    produto varchar(90),
    qtde int,
    fabricante varchar(100),
    lote int
);

select *from tbproduto where produto = "Cafe";

create table tbprofessor(
    codigo int primary key auto_increment,
    professor varchar(90),
    materia varchar(90),
    curso varchar(50)
);
