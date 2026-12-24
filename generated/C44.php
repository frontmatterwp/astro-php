<?php
namespace AstroPHP\Internal\Generated;
final class C44 {
public static function f44($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l3 = ($l1 + 44) & 0xFFFFFFFF;
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 2);
if ($t1) { break 1; }
$t2 = C1580::f1580($l3);
} while (false);
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
$t4 = ($l3 === 2);
if ($t4) { break 2; }
$t5 = $l1 + 48; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$l1 = $l4;
$t6 = (($l3 & 1) === 0);
if ($t6) { continue 1; }
break;
}
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
C1615::f1615($l2, ($l4 + 24) & 0xFFFFFFFF);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l1 === 0);
if ($t8) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t10 = $l4;
if ($t10) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
