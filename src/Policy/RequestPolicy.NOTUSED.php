<?php

namespace App\Policy;

use Authorization\Policy\RequestPolicyInterface;
use Cake\Http\ServerRequest;

class RequestPolicy implements RequestPolicyInterface
{
    /**
     * Method to check if the request can be accessed
     *
     * @param \Authorization\IdentityInterface|null $identity Identity
     * @param \Cake\Http\ServerRequest $request Server Request
     * @return bool
     */
    public function canAccess($identity, ServerRequest $request) : bool 
    {
        //debug($identity);
        #debug($request);die;
        if (
            ($request->getParam('controller') === 'Pages' && $request->getParam('action') === 'display')
            || 
            ($request->getParam('controller') === 'Utilisateurs' && $request->getParam('action') === 'login')
            || 
            ($request->getParam('controller') === 'Utilisateurs' && $request->getParam('action') === 'index')
        ) {
            #debug($request); die;
            return true;
        }

        return false;
    }
     /**
     * Method to check if the request can be accessed
     *
     * @param \Authorization\IdentityInterface|null $identity Identity
     * @param \Cake\Http\ServerRequest $request Server Request
     * @return bool
     */
    public function canLogin($identity, ServerRequest $request) : bool 
    {
        #debug($request);die;
        if (
            ($request->getParam('controller') === 'Utilisateurs' && $request->getParam('action') === 'login')
            || 
            ($request->getParam('controller') === 'Pages' && $request->getParam('action') === 'display')
        )
            return true;

        return false;
    }
}


