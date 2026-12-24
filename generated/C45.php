<?php
namespace AstroPHP\Internal\Generated;
final class C45 {
public static function f45($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 16) & 0xFFFFFFFF;
$l3 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C14::f14($l0, ($l4 + 4294967288) & 0xFFFFFFFF);
C47::f47($l0, $l4);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l3 = $l5;
$t3 = $l5;
if ($t3) { continue 1; }
break;
}
} while (false);
do {
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
C47::f47($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
