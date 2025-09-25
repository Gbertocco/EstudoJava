package registro;

public class informacoes extends condutor {
	private double kmInicio;
	private double kmFinal;
	private String destino;
	private String data;
	
	
	public double getKmInicio() {
		return kmInicio;
	}
	public void setKmInicio(double kmInicio) {
		this.kmInicio = kmInicio;
	}
	
	public double getKmFinal() {
		return kmFinal;
	}
	public void setKmFinal(double kmFinal) {
		this.kmFinal = kmFinal;
	}
	public String getDestino() {
		return destino;
	}
	public void setDestino(String destino) {
		this.destino = destino;
	}
	public String getData() {
		return data;
	}
	public void setData(String data) {
		this.data = data;
	}
	public void mostrarDados() {
		super.mostrarDadosDoCondutor();
		System.out.println("Destino "+getDestino());
		System.out.println("Data: "+getData());
		System.out.println("------------------------------------------------");
		System.out.println("Kilometragem inicial: "+getKmInicio());
		System.out.println("Kilometragem Final: "+getKmFinal());
		System.out.println("------------------------------------------------");
	}
	
}
