package registro;

public class carro {
		private String nome;
		private String placa;
		private String setor;
		private double autonomia;
		
		public String getNome() {
			return nome;
		}
		public void setNome(String nome) {
			this.nome = nome;
		}
		
		public String getPlaca() {
			return placa;
		}
		public void setPlaca(String placa) {
			this.placa = placa;
		}
		
		public String getSetor() {
			return setor;
		}
		public void setSetor(String setor) {
			this.setor = setor;
		}
		
		
		public carro(String nome, String placa) {
	        this.nome = nome;
	        this.placa = placa;
	        this.autonomia = 20;
		}
	
	    public void abastecer() {
	        System.out.println("Abastecimento padrao realizado");
	        this.abastecer(1); 
	    }
	    public void abastecer(int vezes) {
	        double kmAdicionados = vezes * 40.0;
	        this.autonomia += kmAdicionados;
	        System.out.println(kmAdicionados + " km de autonomia adicionados");
	    }
		
		public void mostrarDados() {
			System.out.println("Nome "+getNome());
			System.out.println("Placa: "+getPlaca());
			System.out.println("Setor: "+getSetor());
			System.out.println("Autonomia Atual: " + this.autonomia + " km");
		}
		
}
