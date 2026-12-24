<?php
namespace AstroPHP\Internal\Generated;
final class C81 {
public static function f81($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C1777::f1777(($l1 + 20) & 0xFFFFFFFF, 0, $l0);
C116::f116(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
