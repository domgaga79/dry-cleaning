-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO clientes(nome,email) VALUES ('Cliente Demo A','cliente-a@example.invalid'),('Cliente Demo B','cliente-b@example.invalid');
INSERT INTO servicos(nome,categoria,preco_base,prazo_dias) VALUES ('Lavagem de edredom','Lavagem',65,3),('Passadoria de camisa','Passadoria',15,2),('Lavagem de terno','Lavagem especial',85,4);

SET @c=(SELECT MIN(id) FROM clientes);
SET @c2=(SELECT MAX(id) FROM clientes);
INSERT INTO ordens_servico (numero,cliente_id,data_entrada,previsao_entrega,status,subtotal,total) VALUES ('DEMO-001',@c,CURRENT_DATE,DATE_ADD(CURRENT_DATE,INTERVAL 2 DAY),'lavagem',65,65),('DEMO-002',@c2,CURRENT_DATE,DATE_ADD(CURRENT_DATE,INTERVAL 3 DAY),'recebida',85,85),('DEMO-003',@c,CURRENT_DATE,DATE_ADD(CURRENT_DATE,INTERVAL 1 DAY),'pronta',30,30);
