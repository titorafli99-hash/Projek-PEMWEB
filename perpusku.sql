create database
    if not exists perpusku
    character set utf8mb4
    collate utf8mb4_unicode_ci;

use
    perpusku;

create table
    users (
        id_user int auto_increment primary key,
        username varchar(50) not null unique,
        password varchar(255) not null,
        nama_lengkap varchar(100) not null,
        role enum('petugas', 'pengunjung') not null default 'pengunjung',
        created_at timestamp default current_timestamp
    );

create table
    buku (
        id_buku int auto_increment primary key,
        judul_buku varchar(150) not null,
        pengarang varchar(100) not null,
        tahun_terbit int not null,
        stok int not null default 0
    );

create table
    peminjaman (
        id_peminjaman int auto_increment primary key,
        id_user int not null,
        id_buku int not null,
        tanggal_pesan datetime not null default current_timestamp,
        status enum('pending', 'siap_diambil', 'dipinjam', 'dikembalikan') not null default 'pending',
        constraint fk_peminjaman_user
            foreign key (id_user) references users (id_user)
            on delete cascade
            on update cascade,
        constraint fk_peminjaman_buku
            foreign key (id_buku) references buku (id_buku)
            on delete restrict
            on update cascade
    );

insert into
    users (username, password, nama_lengkap, role)
values
    ('petugas', 'petugas123', 'Petugas PerpusKu', 'petugas'),
    ('pengunjung', 'pengunjung123', 'Pengunjung Contoh', 'pengunjung');

insert into
    buku (judul_buku, pengarang, tahun_terbit, stok)
values
    ('Laskar Pelangi', 'Andrea Hirata', 2005, 5),
    ('Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 3),
    ('Atomic Habits', 'James Clear', 2018, 4),
    ('Negeri 5 Menara', 'Ahmad Fuadi', 2009, 2);
