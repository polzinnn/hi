# Solicita ao usuário para digitar um número
try:
    numero = int(input("Digite um número inteiro: "))

    # Verifica se o número é par ou ímpar
    if numero % 2 == 0:
        print(f"O número {numero} é PAR.")
    else:
        print(f"O número {numero} é ÍMPAR.")

except ValueError:
    print("Entrada inválida. Por favor, digite um número inteiro.")

# --- Adição para o programa não fechar rápido ---
input("\nPressione Enter para sair...")