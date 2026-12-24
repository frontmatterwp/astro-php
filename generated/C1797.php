<?php
namespace AstroPHP\Internal\Generated;
final class C1797 {
public static function f1797($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$l0 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l2 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = $l0;
do {
$l2 = $l2;
$t3 = (($l2 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 !== $l4);
if ($t4) { break 1; }
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = C1937::f1937(unpack('V', $__astroPHP_M, $t5)[1], $l3, $l1);
$t7 = $t6;
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l0 = $l1;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t8 = $l1;
if ($t8) { continue 1; }
break;
}
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
