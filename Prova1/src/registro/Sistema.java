package registro;

public class Sistema {

	public static void main(String[] args) {
		carro c = new carro(null, null);
		
		c.setNome("Uno");
		c.setPlaca("EGI1227");
		c.setSetor("T.I");
		
		informacoes i = new informacoes();
		
		i.setNomeC("Alef Santos");
		i.setRg("283437286");
		
		i.setKmInicio(152670);
		i.setKmFinal(152690);
		i.setDestino("EMAD Vila Barreto");
		i.setData("25/09/2025");
		
		//Mostrar os dados do Carro
		System.out.println("--------------------------------------------------");
		System.out.println("Carro:");
		c.mostrarDados();
				
		//Mostrar dados da Viagem
		System.out.println("--------------------------------------------------");
		System.out.println("Viagem:");
		i.mostrarDados();
		
        //Autonomia
        System.out.println("Abastecendo uma vez");
        c.abastecer();
        c.mostrarDados();
        System.out.println("==========================================");
        
        System.out.println("Pedindo para abastecer 3 vezes");
        c.abastecer(3);
        c.mostrarDados();
        System.out.println("==========================================");
        
        System.out.println("Abastecendo mais uma vez");
        c.abastecer();
        c.mostrarDados();
        System.out.println("==========================================");
		
	}

}
