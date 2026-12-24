<?php
namespace AstroPHP\Internal\Generated;
final class C307 {
public static function f307($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C132::f132($l0);
C106::f106($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
