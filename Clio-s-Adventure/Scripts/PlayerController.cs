using System.Collections;
using System.Collections.Generic;
using UnityEngine.UI;
using UnityEngine;//funciones básicas de Unity

public class PlayerController : MonoBehaviour
{

    public static PlayerController instance;

    [Header("Movimiento")]
    public float moveSpeed;

    [Header("Salto")]
    public float jumpForce;
    private bool canDouble;

    [Header("Componentes")]
    public Rigidbody2D physics;

    [Header("Animator")]
    public Animator animator;
    private SpriteRenderer sRenderer;
    
    [Header("Grounded")]
    private bool isGrounded;
    public Transform groundCheckpoint;
    public LayerMask whatIsGrounded;

    public float knockBackLength, knockBackForce;
    private float knockBackCounter;

    private void Awake() {
        instance = this;
    }

    // Start is called before the first frame update
    void Start()
    {
        animator = GetComponent<Animator>();
        sRenderer = GetComponent<SpriteRenderer>();
    }

    // Update is called once per frame
    void Update()
    {

        if(knockBackCounter <= 0) {
                //reference the input manager of the project
            float x = moveSpeed * Input.GetAxisRaw("Horizontal");
            physics.velocity = new Vector2(x, physics.velocity.y);

            isGrounded = Physics2D.OverlapCircle(groundCheckpoint.position, .2f, whatIsGrounded);

            if(isGrounded) {
                canDouble = true;
            }

            if (Input.GetButtonDown("Jump")) 
            {
                if(isGrounded) {
                    physics.velocity = new Vector2(physics.velocity.x, jumpForce);
                }else {
                    if(canDouble) {
                        physics.velocity = new Vector2(physics.velocity.x, jumpForce);
                        canDouble = false;
                    }
                }
            }
            //se accede al atributo flip del Sprite Renderer 
            //del Player para voltearlo al ir hacia atras.
            if(physics.velocity.x < 0) {
                sRenderer.flipX = true;
            } else if (physics.velocity.x > 0) {
                sRenderer.flipX = false;
            }

        } else {
            knockBackCounter -= Time.deltaTime;

            if(!sRenderer.flipX) {
                physics.velocity = new Vector2(-knockBackForce, physics.velocity.y);
            } else {
                physics.velocity = new Vector2(+knockBackForce, physics.velocity.y);
            }
            
        }

        animator.SetFloat("moveSpeed", Mathf.Abs(physics.velocity.x));
        animator.SetBool("isGrounded",isGrounded);

    }

    public void knockBack() {

        knockBackCounter = knockBackLength;
        physics.velocity = new Vector2(0f,knockBackForce);

    }

}
