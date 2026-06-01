using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class CheckPoint : MonoBehaviour
{

    public SpriteRenderer spriteRenderer;
    public Sprite checkOn, checkOff;

    private void OnTriggerEnter2D(Collider2D other) {

        if(other.CompareTag("Player")) {
            
            CheckPointController.instance.deactivateCheckpoints();
            spriteRenderer.sprite = checkOn;
            CheckPointController.instance.setSpawnPoint(transform.position);

        }

    }

    public void resetCheckPoint() {
        spriteRenderer.sprite = checkOff;
    }

}
