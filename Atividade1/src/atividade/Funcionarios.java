package atividade;

public class Funcionarios {
 String Nome;
 double Salario;
 
 		void aumento (double valor) {
 			this.Salario += valor;
 		}
 		
 		void consultaNome () {
 			System.out.println("Funcionario: " + this.Nome);
 			System.out.println("Salario: " + this.Salario);
 			
 		}
 	}
