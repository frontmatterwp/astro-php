<?php
namespace AstroPHP\Internal\Generated;
final class C1545 {
public static function f1545($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('e', $__astroPHP_M, $t0)[1];
$t1 = __ltu64(((unpack('q', pack('e', $l3))[1]) << (1 & 63)), -9007199254740992);
if ($t1) { break 1; }
$t2 = ($l3 != $l3);
if ($t2) { break 2; }
do {
$t3 = ($l3 == (INF));
if ($t3) { break 1; }
C1798::f1798($l1, 1116198, 7);
break 4;
} while (false);
C1798::f1798($l1, 1116205, 6);
break 3;
} while (false);
$t4 = C1801::f1801($l3, ($l2 + 7) & 0xFFFFFFFF);
C1798::f1798($l1, ($l2 + 7) & 0xFFFFFFFF, ($t4 - (($l2 + 7) & 0xFFFFFFFF)) & 0xFFFFFFFF);
break 2;
} while (false);
C1798::f1798($l1, 1111269, 4);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
