<?php
namespace AstroPHP\Internal\Generated;
final class C417 {
public static function f417($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
C1735::f1735(($l6 + 4) & 0xFFFFFFFF, $l3, $l1, $l2);
C137::f137($l0, $l1, $l2, ($l6 + 4) & 0xFFFFFFFF, $l4, $l5);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
