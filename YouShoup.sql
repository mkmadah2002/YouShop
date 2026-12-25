create database YouShoup ;
create table tags (
    id BIGINT AUTO_INCREMENT primary key not null,
    titre varchar(255) 

);

create table categories (
    id BIGINT AUTO_INCREMENT primary key not null,
    titre varchar(255)
);

create table produits(
    id BIGINT AUTO_INCREMENT primary key not null,
    name  varchar(255),
    prix varchar(255),
    image varchar(255) default null,
    categorie_id BIGINT,
    foreign key (categorie_id) REFERENCES categories(id)
);

create table appartient(
    produit_id bigint not null,
    tag_id bigint not null,
    foreign key (produit_id) REFERENCES produits(id),
    foreign key (tag_id) references tags(id),
    primary key(produit_id,tag_id)  
);

insert into categories (titre) values 
        ("Vêtements") ,
        ("Électronique"), 
        ("Beauté et Cosmétiques"), 
        ("Maison et Décoration") , 
        ("Sport & Loisirs");

insert into tags (titre) values 
        ("Nouveautés"),
        ("Meilleures ventes"),
        ("Promotions"),
        ("Tendances"),
        ("Homme"),
        ("Femme"),
        ("Enfant"),
        ("Petit prix"),
        ("Produits populaires"),
        ("Offres spéciales");

INSERT INTO produits (name, prix, image, categorie_id)
VALUES
('T-shirt Homme', 150.00, 'https://cdn-images.farfetch-contents.com/14/33/01/05/14330105_86649413_1000.jpg', 1),
('Smartphone Samsung', 2500.00, 'https://linksolutions.ma/wp-content/uploads/2025/11/commander-votre-smartphone-samsung-galaxy-a26-rose-p-che-sm-a266bzijmwd-sur-linksolutions-maroc_1.webp', 2),
('Parfum Femme', 350.00, 'https://ma.jumia.is/unsafe/fit-in/680x680/filters:fill(white)/product/83/355456/1.jpg?6563', 3),
('Lampe décorative', 200.00, 'https://www.kitea.com/media/catalog/product/cache/8daee9f31e6437c22901e8b128a45729/g/s/gs-2404083c_1.jpg', 4);

insert into appartient (produit_id,tag_id) values (1,5) , (2,4) ,(3,6) , (4,10)