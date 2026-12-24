<?php
namespace AstroPHP\Internal\Generated;
final class C1765 {
public static function f1765($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l0 = $l0;
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
C132::f132($l0);
C106::f106($l0);
} while (false);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l2;
$t5 = $l2;
if ($t5) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
