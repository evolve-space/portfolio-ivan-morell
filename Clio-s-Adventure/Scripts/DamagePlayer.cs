using System.Collections;
using System.Collections.Generic;
using UnityEngine;

public class DamagePlayer : MonoBehaviour
{
    // Start is called before the first frame update
    void Start()
    {
        
    }

    // Update is called once per frame
    void Update()
    {
        
    }

    //la hitbox de los spikes es "is trigger", solo interactua por codifo
    private void OnTriggerEnter2D(Collider2D other) {
        if(other.tag == "Player") {
            PlayerHealthController.instance.dealDamage();
        }
    }

}
