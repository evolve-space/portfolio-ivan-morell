using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class PlayerHealthController : MonoBehaviour
{

    public static PlayerHealthController instance;

    public int currentHealth, maxHealth;

    public float invincibleLength;
    private float invincibleCounter;

    private SpriteRenderer spriteRenderer;

    private void Awake() {
        instance = this;
    }

    // Start is called before the first frame update
    void Start()
    {
        currentHealth = maxHealth;
        spriteRenderer = GetComponent<SpriteRenderer>();
    }

    // Update is called once per frame
    void Update()
    {
        if(invincibleCounter > 0) {
            invincibleCounter -= Time.deltaTime;
            
            if(invincibleCounter <= 0) {
                spriteRenderer.color = new Color(spriteRenderer.color.r, spriteRenderer.color.g, spriteRenderer.color.b, 1f);
            }

        }
    }

    public void dealDamage() {

        if(invincibleCounter <= 0) {

            currentHealth--;

            PlayerController.instance.animator.SetTrigger("Hurt");

            if(currentHealth <= 0) {

                currentHealth = 0;

                //Muerte del jugador
                //gameObject.SetActive(false);

                LevelManager.instance.respawnPlayer();

            } else {

                invincibleCounter = invincibleLength;
                spriteRenderer.color = new Color(spriteRenderer.color.r, spriteRenderer.color.g, spriteRenderer.color.b, .5f);
                PlayerController.instance.knockBack();

            }

            HeartController.instance.UpdateHeartDisplay();
        }

    }

    public void healPlayer() {
        currentHealth++;
        if(currentHealth > maxHealth) {
            currentHealth = maxHealth;
        }

        HeartController.instance.UpdateHeartDisplay();

    }

}
