package registro;

public class condutor {
	private String nomeC;
	private String rg;
	
	public String getNomeC() {
		return nomeC;
	}
	public void setNomeC(String nomeC) {
		this.nomeC = nomeC;
	}
	
	public String getRg() {
		return rg;
	}
	public void setRg(String rg) {
		this.rg = rg;
	}
	public void mostrarDadosDoCondutor() {
		System.out.println("Condutor "+ getNomeC());
		System.out.println("RG: "+ getRg());
	}
}
