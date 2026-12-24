<?php
namespace AstroPHP\Internal\Generated;
final class C331 {
public static function f331($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return 4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
