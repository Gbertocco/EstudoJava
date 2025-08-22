package atividade;

public class TestaFuncionario {

	public static void main(String[] args) {
		Funcionarios f1 = new Funcionarios();
		
		f1.Nome = "João Marcos";
		f1.Salario = 2345;
		
		Funcionarios f2 = new Funcionarios();
		
		f2.Nome = "Ana Julia";
		f2.Salario = 3242;
		
		System.out.println("O Funcionario: " + f1.Nome);
		System.out.println("Tem um Salario de: " + f1.Salario);
		
		System.out.println("A Funcionaria: " + f2.Nome);
		System.out.println("Tem um salario de: " + f2.Salario);

		System.out.println("Usando o metodo");
		
		f1.aumento(300);
		f2.aumento(149);
		
		f1.consultaNome();
		f2.consultaNome();
		
		
	}

}
